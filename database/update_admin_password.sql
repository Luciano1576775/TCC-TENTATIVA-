-- Script para atualizar a senha do admin no banco existente
-- Execute este arquivo no MySQL para corrigir o login

USE imobiliaria_db;

-- Atualiza a senha do admin para 'admin123'
UPDATE usuarios 
SET senha = '$2y$10$DydMQ9PPccCYD/iZsHe5ZuOT223UfKyXNwXcoCvhR4kvQJfa6IKRK' 
WHERE email = 'admin@imobiliaria.com';

-- Verifica se foi atualizado
SELECT id, nome, email, tipo FROM usuarios WHERE email = 'admin@imobiliaria.com';
