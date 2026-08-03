<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bem vindo ao Spark</title>
    <!-- Bootstrap CSS CDN (For rendering in modern clients/browsers) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Email client specific resets & overrides */
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .btn-custom {
            background-color: #0d6efd;
            color: white !important;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
        }
        .btn-custom:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>
<body class="bg-light py-5">

<div class="container email-container px-0">

    <!-- Header / Hero Image -->
    <div class="bg-primary text-white text-center py-5 px-4 position-relative">
        <!-- Replace with your logo -->
        <div class="mb-3 fs-3 fw-bold">🚀 Spark</div>
        <h1 class="display-6 fw-bold">Seja Bem vindo</h1>
        <p class="lead mb-0">Estamos extremamente felizes em tê-lo aqui.</p>
    </div>

    <!-- Main Body Content -->
    <div class="p-4 p-sm-5 text-dark">
        <p class="fs-5">Olá $NOME</p>
        <p class="text-muted lh-base">
            Você se logou no sistema as $DATA.
        </p>

        <hr class="my-4 text-muted opacity-25">

        <!-- Next Steps / Features Section -->
        
        
        <p class="text-muted small mb-0 d-none">
            Tem dúvidas? Basta responder a este e-mail — nossa equipe de suporte está sempre pronta para ajudar.
        </p>

        <p class="mt-4 mb-0 fw-bold text-secondary">Cheers,<br>The Spark Team</p>
    </div>

    <!-- Footer -->
    <div class="bg-light text-center py-4 px-3 border-top text-muted small">
        <p class="mb-2">© 2026 Spark Inc. All rights reserved.</p>
        <p class="mb-2">123 Innovation Way, Suite 400, Tech City, CA 94016</p>
        <p class="mb-0">
            <a href="#" class="text-decoration-none text-muted me-2 d-none">Preferences</a> 
            <a href="#" class="text-decoration-none text-muted ms-2 d-none">Unsubscribe</a>
        </p>
    </div>

</div>

</body>
</html>