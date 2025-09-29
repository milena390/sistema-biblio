<?php 
session_start();
if (isset($_SESSION['mensagem'])) {
    echo "<p>" . $_SESSION['mensagem'] . "</p>";
    unset($_SESSION['mensagem']);
}

$page = 'cadastrar';
$basePath = '/sistema_books/booksistema/project-app/public'; 

?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Usuário</title>
</head>

    <div class="container">
        <h2>Cadastro de Usuário</h2>
        <form action="<?php echo $basePath; ?>/users/create" method="POST">
            <label>Nome Completo:</label><br>
            <input type="text" name="nome" required><br>

            <label>Email:</label><br>
            <input type="email" name="email" required><br>

            <label>Senha:</label><br>
            <input type="password" name="senha" required><br>

            <button type="submit">Cadastrar</button>
        </form>

        <!-- Botão para redirecionar para a tela inicial -->
        <div class="redirect-button">
            <form action="<?php echo $basePath; ?>/" method="get">
                <button type="submit">Voltar à Página Inicial</button>
            </form>
        </div>
    </div>
