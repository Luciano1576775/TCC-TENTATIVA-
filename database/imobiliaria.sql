CREATE DATABASE imobiliaria;
USE imobiliaria;

CREATE TABLE imoveis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100),
    descricao TEXT,
    tipo VARCHAR(50),
    finalidade VARCHAR(50),
    preco VARCHAR(50),
    cidade VARCHAR(100),
    imagem VARCHAR(255)
);