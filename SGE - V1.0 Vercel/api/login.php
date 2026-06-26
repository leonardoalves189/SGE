<?php

session_start();

if (isset($_SESSION['logado'])){
    header('Location: index.php');
    exit;
}

$erro = '';
$usuario = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $usuario = trim($_POST['usuario'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (
        ($usuario === 'admin' && $senha === '1234') ||
        ($usuario === 'Leonardo' && $senha === '1234') ||
        ($usuario === 'Jeanluca' && $senha === '1234')
    ){
        $_SESSION['logado'] = true;
        $_SESSION['usuario'] = $usuario;
        header('Location: index.php');
        exit;
    }

    $erro = 'Usuário ou senha incorretos';
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu login muito feliz | SGE</title>
    <link rel="icon" type="image/x-icon" href="img/icon.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css.css">
</head>
<body>
    <div class="sge-page-login">
        <header class="sge-header">
            <h1> Sistema de Gestão Escolar | SGE </h1>
        </header>
    </div>
    <main class="login-page">
        <div class="login-container">
            <h1 class="login-titulo">Login</h1>
            <?php
                if(!empty($erro)){
                    echo "<p class='login-erro'>{$erro}</p>";
                }
            ?>

            <form method="post">
                <div class="login-inputbox">
                    <fieldset class="login-fieldset">
                        <input class="login-input" type="text" name="usuario" value="<?= htmlspecialchars($usuario) ?>" required>
                        <label class="login-label">Usuário</label>
                    </fieldset>
                </div>
                <div class="login-inputbox">
                    <fieldset class="login-fieldset">
                        <input class="login-input" type="password" name="senha" required>
                        <label class="login-label">Senha</label>
                    </fieldset>
                </div>
                <br>
                <button class="login-botao" type="submit">Entrar</button>
            </form>
        </div>
    </main>
    <footer class="footer">
        <div class="footer-conteudo">

            <div class="footer-section">
                <h3>Informações</h3>

                <a href="#">Sobre o Sistema</a>
                <a href="#">Fundador</a>
                <a href="#">Termos de Uso</a>
                <a href="#">Política de Privacidade</a>
            </div>

            <div class="footer-section">
                <h3>SGE</h3>

                <a href="#">Cadastrar Alunos</a>
                <a href="#">Buscar Alunos</a>
                <a href="logout.php">Sair</a>
            </div>

        </div>

        <div class="footer-direitos">

            <h3> © 2026 • Todos os direitos reservados à Leonardo Nascimento Alves </h3>

            <div class="footer-redes">

                <div class="h3linksfooter"><a href="https://www.instagram.com/" target="_blank"><i class="fa-brands fa-instagram"></i></a></div>

                <div class="h3linksfooter"><a href="https://x.com/" target="_blank"><i class="fa-brands fa-square-x-twitter"></i></a></div>

                <div class="h3linksfooter"><a href="https://youtube.com/" target="_blank"><i class="fa-brands fa-youtube"></i></a></div>

                <div class="h3linksfooter"><a href="https://facebook.com/" target="_blank"><i class="fa-brands fa-facebook"></i></a></div>

            </div>

        </div>
    </footer>
</body>
</html>