-- =========================================================
-- Duelo de Rota — estrutura do banco MySQL (XAMPP)
-- Importe pelo phpMyAdmin: http://localhost/phpmyadmin > Importar.
-- Etapas 2 e 3 em uso (usuarios). As demais tabelas são usadas na Etapa 4.
-- =========================================================

CREATE DATABASE IF NOT EXISTS duelo_de_rota
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE duelo_de_rota;

-- Etapas 2 e 3: usuários com acesso ao painel (login, CRUD e foto).
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,          -- gravar com password_hash()
    foto VARCHAR(255) NULL,               -- caminho em uploads/usuarios/
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Usuário inicial para o primeiro login no painel (troque a senha depois de entrar).
-- E-mail: admin@dueloderota.com   Senha: admin123
-- A senha está gravada com password_hash(); nunca em texto puro.
INSERT IGNORE INTO usuarios (nome, email, senha) VALUES
    ('Administrador', 'admin@dueloderota.com', '$2y$10$WeXfO6SFiXArvX2k6s6S9u1Pxuh6XlbDIpIbBTwUD7E6AKLJYUDiC');

-- Etapa 4: mensagens do formulário de contato (sobre.php).
CREATE TABLE IF NOT EXISTS mensagens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NOT NULL,
    mensagem TEXT NOT NULL,
    lida TINYINT(1) DEFAULT 0,
    enviada_em DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Etapa 4: conteúdos editáveis pelo painel.
CREATE TABLE IF NOT EXISTS guias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(120) NOT NULL UNIQUE,
    titulo VARCHAR(200) NOT NULL,
    categoria VARCHAR(60) NOT NULL,
    resumo VARCHAR(300) NOT NULL,
    corpo TEXT NOT NULL,
    leitura_min INT DEFAULT 5,
    publicado TINYINT(1) DEFAULT 1,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS campeoes (
    id VARCHAR(40) PRIMARY KEY,           -- mesmo id do Data Dragon (ex.: LeeSin)
    nome VARCHAR(60) NOT NULL,
    titulo VARCHAR(120) NOT NULL,
    rotas VARCHAR(100) NOT NULL,          -- ex.: "meio,topo"
    dificuldade TINYINT NOT NULL DEFAULT 2,
    como_jogar TEXT NULL
);

CREATE TABLE IF NOT EXISTS matchups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    campeao_id VARCHAR(40) NOT NULL,
    oponente_id VARCHAR(40) NOT NULL,
    rota VARCHAR(20) NULL,
    destaque TINYINT(1) DEFAULT 0,
    dicas TEXT NULL,
    UNIQUE KEY par (campeao_id, oponente_id),
    FOREIGN KEY (campeao_id) REFERENCES campeoes(id),
    FOREIGN KEY (oponente_id) REFERENCES campeoes(id)
);
