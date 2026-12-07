-- Banco de dados da Urbanize | E4 - CRUD MySQL
CREATE DATABASE IF NOT EXISTS urbanize CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE urbanize;

CREATE TABLE IF NOT EXISTS produtos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  descricao TEXT NOT NULL,
  preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  estoque INT UNSIGNED NOT NULL DEFAULT 0,
  categoria VARCHAR(60) NOT NULL,
  imagem VARCHAR(255) DEFAULT NULL,
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_produtos_nome (nome), INDEX idx_produtos_categoria (categoria)
) ENGINE=InnoDB;

INSERT INTO produtos (nome, descricao, preco, estoque, categoria, imagem) VALUES
('Camiseta Urbanize Basic','Camiseta casual para o dia a dia.',79.90,12,'Camisetas','camiseta.png'),
('Moletom Urbanize Classic','Moletom confortável de estilo urbano.',159.90,5,'Moletons','moleton.png'),
('Calça Cargo Urbanize','Calça cargo com visual urbano.',179.90,0,'Calças','calcacargo.png'),
('Tênis Urbanize','Tênis casual para completar o visual.',199.90,8,'Calçados','tenis.png'),
('Meias Urbanize','Meias confortáveis para o cotidiano.',29.90,20,'Acessórios','meia.png'),
('Shorts Urbanize','Shorts casual e versátil.',89.90,7,'Roupas','short.png'),
('Touca Urbanize','Touca para dias frios.',49.90,0,'Acessórios','touca.png'),
('Luva Urbanize','Acessório para completar seu estilo.',39.90,4,'Acessórios','luva.png'),
('Boné Urbanize','Boné casual Urbanize.',69.90,10,'Acessórios','bone.png'),
('Moletom Urbanize Premium','Modelo premium da coleção Urbanize.',179.90,3,'Moletons','moleton2.png'),
('Boné Urbanize Premium','Modelo premium da coleção Urbanize.',79.90,6,'Acessórios','bone2.png'),
('Mochila Urbanize','Mochila para acompanhar sua rotina.',149.90,2,'Acessórios','mochila.png');
