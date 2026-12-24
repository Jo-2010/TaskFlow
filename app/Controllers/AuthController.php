<?php
    class AuthController {
        private User $user;

        public function __construct(User $user) {
            $this->user = $user;
        }

        public function getLogin():void {
            $message = $this->consumeFlashMessage();

            if(isset($message)) {
                echo htmlspecialchars($message);
            }
        }

        public function getRegister():void {
            $message = $this->consumeFlashMessage();

            if(isset($message)) {
                echo htmlspecialchars($message);
            }
        }

        public function postLogin(array $datas):void {
            $email = $datas['email'] ?? "";
            $password = $datas['password'] ?? "";

            if($this->login($email, $password)) {
                header("Location: /dashboard");
                exit();
            } else {
                $this->setFlashMessage("Email ou senha incorretos!");
                header("Location: /login");
                exit();
            }
        }

        public function postRegister(array $datas):void {
            $username = $datas['username'] ?? "";
            $email = $datas['email'] ?? "";
            $password = $datas['password'] ?? "";

            if($this->register($username, $email, $password)) {
                $this->setFlashMessage("Cadastro realizado com sucesso!");
                header("Location: /login");
                exit();
            } else {
                $this->setFlashMessage("Cadastro inválido!");
                header("Location: /register");
                exit();
            }
        }

        public function login(string $email, string $password):bool {
            $user = $this->user->findByEmail(trim($email));

            if(!$user) {
                return false;
            }

            if(!$this->user->verifyPassword($password, $user['password'])) {
                return false;
            }

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            return true;
        }

        public function logout():void {
            session_unset();

            if(ini_get("session.use_cookies")) {
                $cookieParams = session_get_cookie_params();

                setcookie(session_name(), "", [
                    'expires' => time() - 3600,
                    'path' => $cookieParams['path'],
                    'domain' => $cookieParams['domain'],
                    'secure' => $cookieParams['secure'],
                    'httponly' => $cookieParams['httponly'],
                    'samesite' => $cookieParams['samesite'] ?? "Lax"
                ]);
            }

            session_destroy();
        }

        public function register(string $username, string $email, string $password):bool {
            if(mb_strlen(trim($username)) < 3 || mb_strlen(trim($username)) > 50) {
                return false;
            }

            if(!filter_var(trim($email), FILTER_VALIDATE_EMAIL) || mb_strlen(trim($email)) > 150) {
                return false;
            }

            if(mb_strlen($password) < 8) {
                return false;
            }

            try {
                return $this->user->create(trim($username), trim($email), $password);
            } catch(mysqli_sql_exception $exception) {
                if($exception->getCode() == 1062) {
                    return false;
                } else {
                    throw $exception;
                }
            }
        }

        private function setFlashMessage(string $message):void {
            $_SESSION['flash_message'] = $message;
        }

        private function consumeFlashMessage():string|null {
            if(isset($_SESSION['flash_message'])) {
                $message = $_SESSION['flash_message'];

                unset($_SESSION['flash_message']);

                return $message;
            } else {
                return null;
            }
        }
    }