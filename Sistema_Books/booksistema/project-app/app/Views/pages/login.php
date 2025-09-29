<?php 
session_start();
if (isset($_SESSION['mensagem'])) {
    echo "<p>" . $_SESSION['mensagem'] . "</p>";
    unset($_SESSION['mensagem']);
}

$page = 'login';
$basePath = '/sistema_books/booksistema/project-app/public'; 

?>

<head>
    <title>Login</title>
</head>
    <div class="container">
        <h2>Login</h2>
        <form action="<?php echo $basePath; ?>/auth/login" method="POST">
            <label>Email:</label><br>
            <input type="email" name="email" required><br>

            <label>Senha:</label><br>
            <input type="password" name="senha" required><br>

            <button name="luffy" type="submit">Entrar</button>
        </form>
    </div>
<?php
if (isset($_POST['luffy'])) {
    header('Location:IndexL.php');
    exit;
}
?>
