<?php
    use Dotenv\Dotenv;

    require_once __DIR__ . "/vendor/autoload.php";
    require_once __DIR__ . "/app/Database/Connection.php";
    require_once __DIR__ . "/app/Models/User.php";
    require_once __DIR__ . "/app/Controllers/AuthController.php";

    $dotenv = Dotenv::createImmutable(__DIR__);
    $dotenv->load();

    session_start();

    // Limpa a autenticação anterior para isolar cada teste.
    unset($_SESSION['user_id'], $_SESSION['username']);

    $dbHost = $_ENV['DB_HOST'];
    $dbUser = $_ENV['DB_USER'];
    $dbPassword = $_ENV['DB_PASS'];
    $dbName = $_ENV['DB_NAME'];
    $dbPort = (int) $_ENV['DB_PORT'];

    $dbConnection = new Connection(
        $dbHost,
        $dbUser,
        $dbPassword,
        $dbName,
        $dbPort
    );

    $userClass = new User($dbConnection->getConnection());
    $authController = new AuthController($userClass);

    if ($authController->login("jose.frauzino@gmail.com", "senha123")) {
        echo "Login efetuado!";
        echo "<br>Usuário: " . $_SESSION['username'];
        echo "<br>ID: " . $_SESSION['user_id'];
    } else {
        echo "E-mail ou senha inválidos!";
    }