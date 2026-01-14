<?php
    class Conexao {        
        public static function pegarConexao() {
            try {
                // PostgreSQL connection
                $host = "127.0.0.1";
                
                $dbname = "cipa_t3";
                $user = "root";
                $password = ""; 
                
                $dsn = "mysql:host={$host};dbname={$dbname}";
                $pdo = new PDO(
                    $dsn,
                    $user,
                    $password
                );

                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                return $pdo;
            } catch (PDOException $e) {
                throw new Exception("Erro de conexão com o banco de dados: " . $e->getMessage());
            }
        }
    }