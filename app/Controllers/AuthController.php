<?php
    class AuthController {
        private User $user;

        public function __construct(User $user) {
            $this->user = $user;
        }

        public function login(string $email, string $password):bool {
            $user = $this->user->findByEmail($email);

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
    }