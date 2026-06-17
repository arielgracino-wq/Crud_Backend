-- Banco de dados: loja_produtos
-- Execute este script no phpMyAdmin (XAMPP) para criar o banco e a tabela.

CREATE DATABASE IF NOT EXISTS loja_produtos
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE loja_produtos;

CREATE TABLE IF NOT EXISTS produtos (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  nome            VARCHAR(120)    NOT NULL,
  descricao       TEXT            NOT NULL,
  categoria       VARCHAR(80)     NOT NULL,
  quantidade      INT             NOT NULL DEFAULT 0,
  preco           DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
  data_cadastro   DATE            NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dados de exemplo (opcional)
INSERT INTO produtos (nome, descricao, categoria, quantidade, preco, data_cadastro) VALUES
('Caderno 10 matérias', 'Caderno espiral capa dura', 'Papelaria', 50, 24.90, CURDATE()),
('Caneta Azul', 'Caneta esferográfica 1.0mm', 'Papelaria', 200, 2.50, CURDATE()),
('Mouse USB', 'Mouse óptico 1600 DPI', 'Informática', 30, 39.90, CURDATE());
