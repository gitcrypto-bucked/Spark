<?php
declare(strict_types=1);
namespace Core\Facades;
use \Spark\Facades\PDO;


class DB 
{
    protected static  $table = null;
    protected static  $sql = null;
    protected static  $select = ['*'];
    protected static  $where = [];
    protected static  $params = [];
    protected static  $order = [];
    protected static  $joins = [];
    protected static  $leftJoins = [];
    protected static  $whereIn = [];
    protected static  $whereNot = [];
   

    public static function __callStatic($name, $arg)
    {
         if (method_exists(self::class, $name)) {
                return self::$name(...$args);
            }
    }

    public static function conect()
    {
        return PDO::pdo();
    }

    public static function table(string $table)
    {
       static::$table = $table;
       return self::class;
    }

    public static function select(array $columns = ['*'])
    {
        static::$select = $columns;
        return self::class;
    }

    public static function where(string $column, string $operator, $value)
    {
         static ::$where[] = ['column' => $column, 'operator' => $operator, 'value' => $value];
         static ::$params[":{$column}"] = $value; // Simple parameter binding example
         return self::class;
    }

    public static function whereIn(string $column, array $value)
    {
        $operator = " IN ";
        static::$whereIn = ['column' => $column, 'operator' => $operator, 'value' => $value];
        return self::class;
    }

    public static function whereNot(string $column,array $value)
    {
        $operator = " NOT IN";
        static::$whereNot = ['column' => $column, 'operator' => $operator, 'value' => $value];
        return self::class;
    }

    public static function order(string $column, string $direction = 'ASC')
    {
        static::$order = ['column' => $column, 'direction' => $direction];
        return self::class;
    }

    public static function join(string $join = 'JOIN',string $table, string $tableColumn, string $operator,string $tableJoinColumn)
    {
        static::$joins[]= [
            'type' => $join,
            'table' => $table,
            'tableColumn' => $tableColumn,
            'operator' => $operator,
            'tableJoinColumn' => $tableJoinColumn
        ];
        return self::class;
    }

    protected static function QueryBuilder()
    {
        self::$sql=  "SELECT " . implode(', ', self::$select) . " FROM " . (self::$table);
          /** Queries with Join/ left Join statement */
        if(!empty(self::$joins) && !empty(static::$where))
        {
                
                $joinClauses = [];
                foreach(static::$joins as $join)
                {
                    $joinClauses[] = strtoupper($join['type'])." ".$join['table']." ON ".$join['table'].'.'.$join['tableColumn']." ".$join['operator']." ".self::$table.'.'.$join['tableJoinColumn'].' ';
                }    
                self::$sql.=' '.implode(' ', $joinClauses);

                $whereClauses = [];
                foreach (static::$where as $condition) 
                {
                    $whereClauses[] = self::$table.'.'.$condition['column']." {$condition['operator']} :{$condition['column']}";
                }
            static::$sql .= " WHERE " . implode(' AND ', $whereClauses);
        } 

        if(!empty(self::$whereIn) && !empty(self::$joins))
        {   
            $joinClauses = [];
            foreach(static::$joins as $join)
            {
                $joinClauses[] = strtoupper($join['type'])." ".$join['table']." ON ".$join['table'].'.'.$join['tableColumn']." ".$join['operator']." ".self::$table.'.'.$join['tableJoinColumn'].' ';
            }    
            self::$sql.=' '.implode(' ', $joinClauses);

            $placeholders = implode(',', array_fill(0, count(static::$whereIn['value']), '?'));
            static::$sql.=" WHERE ".self::$table.'.'.static::$whereIn['column'].static::$whereIn['operator']."($placeholders)";
            static::$params = static::$whereIn['value'];
        }

        if(!empty(static::$whereNot) && !empty(self::$joins))
        {
            $joinClauses = [];
            foreach(static::$joins as $join)
            {
                $joinClauses[] = strtoupper($join['type'])." ".$join['table']." ON ".$join['table'].'.'.$join['tableColumn']." ".$join['operator']." ".self::$table.'.'.$join['tableJoinColumn'].' ';
            }    
            self::$sql.=' '.implode(' ', $joinClauses);

            $placeholders = implode(',', array_fill(0, count(static::$whereNot['value']), '?'));
            static::$sql .=" WHERE ".self::$table.'.'.static::$whereNot['column'].static::$whereNot['operator']."($placeholders)";
            static::$params = static::$whereNot['value'];
        }    

        
        /** Queries without Join/ left Join statement */

        if (!empty(static::$where) && empty(self::$joins)) 
        {
            $whereClauses = [];
            foreach (static::$where as $condition) {
                $whereClauses[] = "{$condition['column']} {$condition['operator']} :{$condition['column']}";
            }
            static::$sql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        if(!empty(static::$whereIn) && empty(self::$joins))
        {
            $placeholders = implode(',', array_fill(0, count(static::$whereIn['value']), '?'));
            static::$sql.=" WHERE ".static::$whereIn['column'].static::$whereIn['operator']."($placeholders)";
            static::$params = static::$whereIn['value'];
        }  
       
        if(!empty(static::$whereNot) && empty(self::$joins))
        {
            $placeholders = implode(',', array_fill(0, count(static::$whereNot['value']), '?'));
            static::$sql .=" WHERE ".static::$whereNot['column'].static::$whereNot['operator']."($placeholders)";
            static::$params = static::$whereNot['value'];
        }  

        if(!empty(static::$order) && empty(self::$joins))
        {
            static::$sql .= " ORDER BY ".static::$order['column']. " ".static::$order['direction']; 
        }

        return self::$sql;
    }

    public static function get()
    {
        self::$sql= (self::QueryBuilder());
        $conn = self::conect();
        $stmt = $conn->prepare(static::$sql);
        try
        {   
            $stmt->execute(static::$params);
            static::$where = [];
            static::$whereIn = [];
            static::$whereNot = [];
            static::$sql = null;
            static::$params = null;
        }
        catch(\Exception $e)
        {
            throw new \Exception("Something went wrong! ".$e->getMessage()); exit;
        }
        $result =  $stmt->fetchAll(\PDO::FETCH_ASSOC);    
       return $result; exit;
    }

    public static function paginate( int $limit, int $page = 1)
    {
        $Totpages = 1;

        $conn = static::conect();

        self::$sql=  "SELECT " . implode(', ', self::$select) . " FROM " . self::$table;

        $stmt = $conn->query(static::$sql);
        $registros = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        unset($stmt);
        unset($conn);

        if(!empty($registros))
        {
            $Totpages = intval(intval(sizeof($registros)) / intval($limit));
        }

        self::$sql = self::QueryBuilder();

        if(intval($page) ==1 )
        {
            static::$sql.= " LIMIT 0, {$limit} ";
        }
        else
        {
            //$offset = ($currentPage - 1) * $itemsPerPage;
            $till = ($page -1) * $limit;
            static::$sql.= " LIMIT {$till}, {$limit} ";
        }


        $conn = static::conect();
        $stmt = $conn->prepare(static::$sql);

        try
        {
            $stmt->execute(static::$params);
            static::$sql = null;
            $whereClauses = [];
            static::$params = [];
             static::$where = [];
            static::$whereIn = [];
            static::$whereNot = [];
            static::$sql = null;
            static::$params = null;
        }
        catch(\Exception $e)
        {
            throw new \Exception("Something went wrong! ".$e->getMessage()); exit;
        }
        $result =  $stmt->fetchAll(\PDO::FETCH_ASSOC);
        return  ['items'=>$result, 'pages'=>$Totpages,'page'=>$page];
            
    }

    public static function insert(array $insert)
    {
        $con = static::conect();

       $SQL = "INSERT  INTO ".static::$table." (".implode(', ', array_keys($insert)).") VALUES ( :".implode(', :',array_keys($insert)).")";

       return $con->prepare($SQL)->execute($insert);
    }

    public static function onDuplicateKeyInsert(array $data)
    {
       self::$sql=  "INSERT INTO ".static::$table ." (".implode(', ', array_keys($data)).") VALUES ( :".implode(', :',array_keys($data)).") ON DUPLICATE KEY UPDATE ";

        $keys = array_keys($data);
        for($i = 0 ; $i <sizeof($keys); $i++)
        {
            if($i+1 == sizeof($keys))
            {
                self::$sql.= " ".$keys[$i]."=:".$keys[$i]." ";
            }  
            else
            {
                self::$sql.=" ".$keys[$i]."=:".$keys[$i].", ";
            }      
        }

        $con = static::conect();
        return $con->prepare(self::$sql)->execute($data); static::$params = null; 
    }

    public static function update(array $data)
    {
        $con = static::conect();
    
        $SQL = "UPDATE  {self::$table} SET ".implode(', ', array_map(function($key) { return "{$key}=:{$key}"; }, array_keys($data)));

        if (!empty(static::$where)) 
        {
            $whereClauses = [];
            foreach ($this->where as $condition) {
                $whereClauses[] = "{$condition['column']} {$condition['operator']} :{$condition['column']}";
            }
            $SQL .= " WHERE " . implode(' AND ', $whereClauses);
        }
        $data[$this->where[0]['column']] =  $this->where[0]['value'];

        return $con->prepare($SQL)->execute($data); static::$where = []; static::$params = null;
    }


    public static function delete()
    {
        $conn = static::conect();
        static::$sql=  "DELETE  FROM " . self::$table;

        if (!empty(static::$where) ) 
        {
            $whereClauses = [];
            foreach (static::$where as $condition) {
                $whereClauses[] = "{$condition['column']} {$condition['operator']} :{$condition['column']}";
            }
            static::$sql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        $stmt = $conn->prepare(static::$sql);
        try
        {
            $result =  $stmt->execute(static::$params);
            static::$sql = null;
            static::$params = null;
            static::$where = [];
        }
        catch(\Exception $e)
        {
            throw new \Exception("Something went wrong! ".$e->getMessage()); exit;
        }
        return $result;
    }


    
}
