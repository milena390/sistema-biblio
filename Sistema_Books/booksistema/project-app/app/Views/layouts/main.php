<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Sistema MVC'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #FFD1DC;
            font-family: Arial, sans-serif;
            text-align: center;
            color: #8B4513;
        }
        .container {
            margin-top: 50px;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
            background-color: #FFEEF0;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 3px 3px 15px rgba(0, 0, 0, 0.2);
        }
        h2 {
            font-size: 28px;
            font-weight: bold;
        }
        label {
            font-size: 18px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 5px 0 15px;
            border-radius: 8px;
            border: 1px solid #8B4513;
            font-size: 16px;
        }
        button {
            background-color: #FFB6C1;
            border: none;
            color: #8B4513;
            padding: 15px 30px;
            font-size: 18px;
            cursor: pointer;
            border-radius: 10px;
            box-shadow: 3px 3px 10px rgba(0, 0, 0, 0.2);
        }
        button:hover {
            background-color: #FFA6B6;
        }
        .redirect-button {
            margin-top: 20px;
        }

        img{
            width: 200px;  /* aumenta/diminui largura */
            height: auto; 
        }
    </style>
</head>
<body>
    <?php $basePath = '/sistema_books/booksistema/project-app/public'; ?>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="<?php echo $basePath; ?>/">Sistema MVC</a>
            <div class="navbar-nav">
                <a class="nav-link <?php echo ($page ?? '') === 'home' ? 'active' : ''; ?>" href="<?php echo $basePath; ?>/">Home</a>
                <a class="nav-link <?php echo ($page ?? '') === 'users' ? 'active' : ''; ?>" href="<?php echo $basePath; ?>/users">Usuários</a>
                <a class="nav-link <?php echo ($page ?? '') === 'login' ? 'active' : ''; ?>" href="<?php echo $basePath; ?>/login">Login</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php echo $content ?? ''; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>