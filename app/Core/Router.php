<?php
    class Router {
        private array $routes = [
            'GET' => [],
            'POST' => []
        ];

        public function get(string $path, callable $action):void {
            $this->routes['GET'][$path] = $action;
        }

        public function post(string $path, callable $action):void {
            $this->routes['POST'][$path] = $action;
        }

        public function dispatch():bool {
            $method = $_SERVER['REQUEST_METHOD'];
            $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

            if(isset($this->routes[$method][$path]) && $method === "GET") {
                call_user_func($this->routes[$method][$path]);

                return true;
            } else if(isset($this->routes[$method][$path]) && $method === "POST") {
                call_user_func($this->routes[$method][$path], $_POST);

                return true;
            } else {
                http_response_code(404);

                return false;
            }
        }
    }