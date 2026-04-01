-- ============================================
-- SISTEMA DE GESTÃO IMOBILIÁRIA - BANCO DE DADOS
-- ============================================

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS imobiliaria_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE imobiliaria_db;

-- ============================================
-- TABELA DE USUÁRIOS
-- ============================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('admin', 'usuario') DEFAULT 'usuario',
    telefone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABELA DE IMÓVEIS
-- ============================================
CREATE TABLE IF NOT EXISTS imoveis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    tipo ENUM('venda', 'aluguel') NOT NULL,
    preco DECIMAL(12,2) NOT NULL,
    descricao TEXT,
    endereco VARCHAR(255) NOT NULL,
    bairro VARCHAR(100) NOT NULL,
    cidade VARCHAR(100) NOT NULL,
    estado VARCHAR(2) NOT NULL,
    area INT, -- em metros quadrados
    quartos INT DEFAULT 0,
    banheiros INT DEFAULT 0,
    garagem INT DEFAULT 0,
    imagem VARCHAR(255),
    status ENUM('disponivel', 'vendido', 'alugado') DEFAULT 'disponivel',
    destaque BOOLEAN DEFAULT FALSE,
    usuario_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- TABELA DE MENSAGENS DE CONTATO
-- ============================================
CREATE TABLE IF NOT EXISTS contatos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefone VARCHAR(20),
    assunto VARCHAR(200) NOT NULL,
    mensagem TEXT NOT NULL,
    imovel_id INT,
    lida BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (imovel_id) REFERENCES imoveis(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- ÍNDICES PARA MELHORAR PERFORMANCE
-- ============================================
CREATE INDEX idx_imoveis_tipo ON imoveis(tipo);
CREATE INDEX idx_imoveis_status ON imoveis(status);
CREATE INDEX idx_imoveis_cidade ON imoveis(cidade);
CREATE INDEX idx_imoveis_preco ON imoveis(preco);

-- ============================================
-- DADOS INICIAIS - ADMINISTRADOR PADRÃO
-- ============================================
-- Senha: admin123 (hash bcrypt)
INSERT INTO usuarios (nome, email, senha, tipo, telefone) VALUES
('Administrador', 'admin@imobiliaria.com', '$2y$10$DydMQ9PPccCYD/iZsHe5ZuOT223UfKyXNwXcoCvhR4kvQJfa6IKRK', 'admin', '(11) 99999-9999');

-- ============================================
-- IMÓVEIS DE EXEMPLO
-- ============================================
INSERT INTO imoveis (titulo, tipo, preco, descricao, endereco, bairro, cidade, estado, area, quartos, banheiros, garagem, imagem, destaque) VALUES

('Apartamento Moderno no Centro', 'venda', 450000.00, 
'Apartamento reformado com 2 quartos, sala ampla, cozinha integrada, banheiro social. Prédio com elevador, portaria 24h e academia. Localização privilegiada próximo a shoppings e transporte público.',
'Rua das Flores, 123', 'Centro', 'São Paulo', 'SP', 65, 2, 1, 1, 'apartamento1.jpg', TRUE),

('Casa de Praia com Piscina', 'aluguel', 8500.00, 
'Linda casa de praia com 3 suítes, piscina, churrasqueira e vista para o mar. Condomínio fechado com segurança 24h. Perfeita para temporada ou moradia.',
'Av. Beira Mar, 500', 'Praia do Forte', 'Salvador', 'BA', 200, 3, 4, 2, 'casa_praia.jpg', TRUE),

('Cobertura Duplex de Luxo', 'venda', 1200000.00, 
'Cobertura duplex com 4 suítes, terraço gourmet, vista panorâmica da cidade. Acabamento de alto padrão, piso em porcelanato, cozinha americana com ilha. 3 vagas de garagem.',
'Alameda dos Anjos, 800', 'Jardins', 'São Paulo', 'SP', 180, 4, 5, 3, 'cobertura.jpg', TRUE),

('Casa Térrea em Condomínio', 'venda', 680000.00, 
'Casa térrea com 3 quartos (1 suíte), sala de estar, cozinha americana, quintal com churrasqueira. Condomínio com playground e portaria controlada.',
'Rua das Acácias, 45', 'Parque Residencial', 'Curitiba', 'PR', 120, 3, 2, 2, 'casa_condominio.jpg', TRUE),

('Sala Comercial no Corporate', 'aluguel', 3500.00, 
'Sala comercial com 45m², piso elevado, ar-condicionado central, recepção. Edifício corporativo com elevadores, segurança 24h e parking.',
'Torre Business, 12º andar', 'Centro Empresarial', 'Rio de Janeiro', 'RJ', 45, 0, 1, 1, 'sala_comercial.jpg', FALSE),

('Apartamento Kitnet Estudantil', 'aluguel', 1200.00, 
'Kitnet compacta e funcional próxima à universidade. Mobilhada, com banheiro, cozinha americana. Condomínio com lavanderia coletiva.',
'Rua Universitária, 78', 'Campus', 'Campinas', 'SP', 30, 1, 1, 0, 'kitnet.jpg', FALSE),

('Casa com Jardim Grande', 'venda', 950000.00, 
'Casa espaçosa com 4 quartos, 2 suítes, sala de estar, sala de jantar, cozinha ampla, dependência de empregada. Jardim de 200m² com pomar.',
'Rua das Palmeiras, 200', 'Vila Nova', 'Belo Horizonte', 'MG', 350, 4, 3, 4, 'casa_jardim.jpg', TRUE),

('Loft Industrial Loft', 'aluguel', 4200.00, 
'Loft com estilo industrial, pé-direito alto, janela de ferro,厨房 integrada. Prédio revitalizado no centro histórico.',
'Rua das Indústrias, 330', 'Centro Histórico', 'Porto Alegre', 'RS', 70, 1, 1, 1, 'loft.jpg', FALSE),

('Sobrado Familiar 3 Dorms', 'venda', 520000.00, 
'Sobrado com 3 dormitórios, closet, banheiro social, sala, cozinha, área de serviço. Quintal com churrasqueira. Próximo a escolas e comércio.',
'Rua Esperança, 156', 'Residencial São José', 'Brasília', 'DF', 110, 3, 2, 2, 'sobrado.jpg', FALSE),

('Flat para Investimento', 'aluguel', 2800.00, 
'Flat bem localizado, mobiliado, com cozinha americana, ar-condicionado. Edifício com piscina, academia, lavanderia. Ideal para investidores.',
'Shopping Square, 890', 'Alphaville', 'Santos', 'SP', 38, 1, 1, 1, 'flat.jpg', TRUE);
