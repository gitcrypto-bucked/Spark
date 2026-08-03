<?php

namespace database\migrations;

use \Spark\Facades\config;

use \Spark\Facades\PDO;

class User
{

	public static function up()
	{

		config::env();

		$conn = PDO::pdo();

		$conn->exec("CREATE TABLE IF NOT EXISTS `user` (
					`id` bigint NOT NULL AUTO_INCREMENT,
					`name` varchar(191) DEFAULT NULL,
					`email` varchar(191) DEFAULT NULL,
					`password` varchar(191) DEFAULT NULL,
					`created_at` timestamp NULL DEFAULT NULL,
					`updated_at` timestamp NULL DEFAULT NULL,
					`active` char(1) DEFAULT '0',
					PRIMARY KEY (`id`),
					UNIQUE KEY `email` (`email`)
					) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci");

		$db = "Spark";

		$stmt = $conn->query("SELECT * FROM ".$db.".users");

		$user = $stmt->fetchAll();

		if($user != [])
		{
			 echo "Table users already up".PHP_EOL;die(); 
		}
		else echo "Table users successfully created".PHP_EOL;  die();

	}
}
