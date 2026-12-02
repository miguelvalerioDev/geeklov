CREATE DATABASE IF NOT EXISTS geeklove_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE geeklove_db;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    idade INT NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    filme_favorito VARCHAR(150) NOT NULL,
    estilo_musica VARCHAR(100) NOT NULL,
    livro_favorito VARCHAR(150) NOT NULL,
    serie_anime VARCHAR(150),
    bio TEXT,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);