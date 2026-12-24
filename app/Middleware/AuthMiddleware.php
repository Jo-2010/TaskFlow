<?php
    class AuthMiddleware {
        public static function requireAuthentication(string $redirectUrl):void {
            if(!isset($_SESSION['user_id'])) {
                header("Location: " . $redirectUrl);
                exit();
            }
        }
    }