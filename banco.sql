-- =======================================================
-- CRIAÇÃO DO BANCO DE DATOS
-- =======================================================

CREATE DATABASE IF NOT EXISTS portfolio
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- =======================================================
-- SELECIONA O BANCO
-- =======================================================

USE portfolio;

-- =======================================================
-- CRIAÇÃO DA TABELA USUARIOS
-- =======================================================

CREATE TABLE IF NOT EXISTS usuarios (
    -- ID único do usuário
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    -- Nome do usuário
    nome VARCHAR(100) NOT NULL,

    -- E-mail do usuário
    -- UNIQUE impede dois usuários com o mesmo e-mail
    email VARCHAR(150) NOT NULL UNIQUE,

    -- Senha
    -- VARCHAR(255) é suficiente para armazenar
    -- o hash produzido pelo password_hash()
    senha VARCHAR(255) NOT NULL,

    -- Data e hora em que o cadastro foi realizado
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);