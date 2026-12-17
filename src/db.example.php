<?php
// Modelo da ligação à base de dados.
// Copia este ficheiro para db.php e preenche os dados da tua máquina.
$host = 'localhost';
$bd = 'boa_paragem';
$utilizador = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$bd;charset=utf8mb4",
        $utilizador,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Erro na ligação à base de dados.');
}
