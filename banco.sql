CREATE DATABASE IF NOT EXISTS acerte_a_toupeira
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE acerte_a_toupeira;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    data_nascimento DATE NOT NULL,
    cpf VARCHAR(14) NOT NULL,
    telefone VARCHAR(25) NOT NULL,
    email VARCHAR(254) NOT NULL,
    username VARCHAR(50) NOT NULL,
    senha_hash VARCHAR(255) NOT NULL,
    UNIQUE KEY uq_usuarios_username (username),
    UNIQUE KEY uq_usuarios_cpf (cpf)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS partidas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    linhas TINYINT UNSIGNED NOT NULL,
    colunas TINYINT UNSIGNED NOT NULL,
    modalidade ENUM('classica', 'explosiva') NOT NULL,
    acertos_totais INT UNSIGNED NOT NULL,
    pontuacao INT NOT NULL,
    nivel INT UNSIGNED NOT NULL,
    data_hora TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_partidas_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id),
    CONSTRAINT chk_partidas_tabuleiro CHECK (
        linhas > 0 AND colunas > 0 AND linhas * colunas BETWEEN 4 AND 64
    ),
    CONSTRAINT chk_partidas_nivel CHECK (nivel >= 1),
    CONSTRAINT chk_partidas_pontuacao CHECK (modalidade = 'explosiva' OR pontuacao >= 0)
) ENGINE=InnoDB;
