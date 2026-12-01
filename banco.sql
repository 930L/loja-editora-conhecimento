-- =====================================================
-- Banco de dados da Loja - Editora do Conhecimento
-- Importe este arquivo no phpMyAdmin (aba "Importar")
-- =====================================================

-- Garante que os acentos sejam lidos corretamente
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS loja_editora
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_general_ci;

USE loja_editora;

-- Administradores que podem acessar o painel
CREATE TABLE administradores (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50)  NOT NULL UNIQUE,
    senha   VARCHAR(255) NOT NULL          -- senha criptografada com password_hash()
);

-- Categorias dos livros
CREATE TABLE categorias (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL
);

-- Produtos (livros) da loja
CREATE TABLE produtos (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    titulo       VARCHAR(150)  NOT NULL,
    autor        VARCHAR(100),
    descricao    TEXT,
    preco        DECIMAL(10,2) NOT NULL,
    estoque      INT           NOT NULL DEFAULT 0,
    imagem       VARCHAR(255),                       -- nome do arquivo na pasta uploads/
    categoria_id INT,
    criado_em    DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
);

-- Pedidos feitos pelos clientes
CREATE TABLE pedidos (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    cliente    VARCHAR(100)  NOT NULL,
    email      VARCHAR(100)  NOT NULL,
    telefone   VARCHAR(20),
    endereco   VARCHAR(255)  NOT NULL,
    total      DECIMAL(10,2) NOT NULL,
    status     VARCHAR(20)   NOT NULL DEFAULT 'Pendente',
    criado_em  DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Itens de cada pedido (relação pedido x produto)
CREATE TABLE itens_pedido (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id      INT NOT NULL,
    produto_id     INT,
    titulo         VARCHAR(150)  NOT NULL,           -- guarda o título da época da compra
    quantidade     INT           NOT NULL,
    preco_unitario DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pedido_id)  REFERENCES pedidos(id)  ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE SET NULL
);

-- =====================================================
-- Dados iniciais
-- =====================================================

-- Usuário: admin  |  Senha: admin123
INSERT INTO administradores (usuario, senha) VALUES
('admin', '$2y$10$iXyR8xbxcGFdkN7f2yNkfOiCUoeacmmYHgc9XO7r53v3tCEyP0vma');

INSERT INTO categorias (nome) VALUES
('Umbanda'),
('Espiritismo'),
('Espiritualismo'),
('Autoconhecimento');

-- Produtos de exemplo (preços fictícios, apenas para teste)
INSERT INTO produtos (titulo, autor, descricao, preco, estoque, categoria_id) VALUES
('A Ascensão do Espírito', '', 'Obra sobre a evolução espiritual e o autoconhecimento.', 49.90, 20, 3),
('Apometria Para Iniciantes', '', 'Introdução aos fundamentos e à prática da apometria.', 54.90, 15, 3),
('Atlântida II', '', 'Estudo espiritualista sobre a civilização atlante.', 59.90, 10, 3),
('Causas da Umbanda 2', '', 'Aprofundamento nos fundamentos da Umbanda.', 44.90, 12, 1),
('Formas do Pensamento', '', 'Como os pensamentos influenciam a vida espiritual.', 39.90, 25, 4),
('Mecanismos Cósmicos', '', 'Reflexões sobre as leis universais.', 52.90, 8, 2);
