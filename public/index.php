<?php
    use Dotenv\Dotenv;

    require_once __DIR__ . "/../vendor/autoload.php";
    require_once __DIR__ . "/../app/Database/Connection.php";
    require_once __DIR__ . "/../app/Models/User.php";
    require_once __DIR__ . "/../app/Controllers/AuthController.php";
    require_once __DIR__ . "/../app/Middleware/AuthMiddleware.php";
    require_once __DIR__ . "/../app/Core/Router.php";

    session_start();

    $dotEnv = Dotenv::createImmutable(__DIR__ . "/..");

    $dotEnv->load();

    $dbHost = $_ENV['DB_HOST'];
    $dbUser = $_ENV['DB_USER'];
    $dbPass = $_ENV['DB_PASS'];
    $dbName = $_ENV['DB_NAME'];
    $dbPort = (int) $_ENV['DB_PORT'];
    $dbConnection = new Connection($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
    $user = new User($dbConnection->getConnection());
    $authController = new AuthController($user);
    $router = new Router();

    $router->get('/login', [$authController, 'getLogin']);
    $router->get('/register', [$authController, 'getRegister']);
    $router->get('/dashboard', function() {
        AuthMiddleware::requireAuthentication('/login');

        echo "Bem-vindo, " . htmlspecialchars($_SESSION['username']);
    });
    $router->post('/login', [$authController, 'postLogin']);
    $router->post('/register', [$authController, 'postRegister']);

    if($router->dispatch()) {
        echo "<br>Ação encontrada e executada";
    } else {
        echo "<br>Ação não encontrada";
        echo "<br>Erro HTTP: " . http_response_code();
    }