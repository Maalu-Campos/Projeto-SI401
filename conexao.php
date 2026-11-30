<?php

declare(strict_types=1);

function obterConexao(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $host = getenv('SI401_DB_HOST') ?: '127.0.0.1';
    $porta = getenv('SI401_DB_PORT') ?: '3306';
    $banco = getenv('SI401_DB_NAME') ?: 'acerte_a_toupeira';
    $usuario = getenv('SI401_DB_USER') ?: 'root';
    $senha = getenv('SI401_DB_PASSWORD');

    $pdo = new PDO(
        "mysql:host=$host;port=$porta;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha === false ? '' : $senha,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    return $pdo;
}
