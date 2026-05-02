CREATE DATABASE IF NOT EXISTS pesquisa_letramento CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pesquisa_letramento;

CREATE TABLE participantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    idade VARCHAR(20) NOT NULL,
    escolaridade VARCHAR(50) NOT NULL,
    area VARCHAR(100) NOT NULL,
    profissao VARCHAR(50) NOT NULL,
    frequencia_digital VARCHAR(30) NOT NULL,
    acesso_internet VARCHAR(30) NOT NULL,
    aceitou_tcle TINYINT(1) NOT NULL,
    codigo_anonimo VARCHAR(32) UNIQUE NOT NULL,
    data_resposta DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE respostas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    participante_id INT NOT NULL,
    pergunta_id VARCHAR(10) NOT NULL,
    resposta TEXT NOT NULL,
    tipo VARCHAR(30) NOT NULL,
    eixo VARCHAR(50),
    FOREIGN KEY (participante_id) REFERENCES participantes(id) ON DELETE CASCADE
) ENGINE=InnoDB;