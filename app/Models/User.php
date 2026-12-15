<?php
    class User {
        private mysqli $connection;
        
        public function __construct(mysqli $connection) {
            $this->connection = $connection;
        }

        public function create(string $username, string $email, string $password):bool {
            $password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users(username, email, password) VALUES(?, ?, ?)";
            $stmt = $this->connection->prepare($sql);

            $stmt->bind_param("sss", $username, $email, $password);

            return $stmt->execute();
        }

        public function findByEmail(string $email):array|null {
            $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";
            $stmt = $this->connection->prepare($sql);

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            $stmt->close();

            return $user;
        }

        public function verifyPassword(string $password, string $hash):bool {
            return password_verify($password, $hash);
        }
    }