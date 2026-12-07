<?php
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    class Connection {
        private mysqli $connection;

        public function __construct(string $hostname, string $username, string $password, string $database, int $port) {
            $this->connection = new mysqli($hostname, $username, $password, $database, $port);

            $this->connection->set_charset("utf8mb4");
        }

        public function getConnection():mysqli {
            return $this->connection;
        }
    }