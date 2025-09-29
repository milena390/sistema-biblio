<?php 
$page = 'home';
$basePath = '/sistema_books/booksistema/project-app/public'; 

?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doceria PJ</title>
    <link rel="stylesheet" type="text/css" href="<?=$publicPath . '/css/form.css'?>" media="screen" />

</head>
<body>
    <div class="container">
        <!-- Logotipo -->
        <img src="/sistema_books/booksistema/project-app/app/Views/pages/login.jpeg" alt="Logo da Doceria PJ" class="logo">

        <h1>Bem-vindo ao Mundo dos Doces!</h1>
        <p>Faça seu login ou cadastro para explorar nossas delícias açucaradas.</p>
        <div class="buttons">
            <form action="<?php echo $basePath; ?>/login" method="get" style="display: inline;">
                <button type="submit">Login</button>
            </form>
            <form action="<?php echo $basePath; ?>/users" method="get" style="display: inline;">
                <button type="submit">Cadastro</button>
            </form>
        </div>
    </div>

