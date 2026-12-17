CREATE DATABASE IF NOT EXISTS hyper_level
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hyper_level;

-- Tabela "um" do relacionamento 1xN
CREATE TABLE generos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Tabela "muitos": cada jogo pertence a um gênero
CREATE TABLE jogos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(100) NOT NULL,
  genero_id INT NOT NULL,
  nota DECIMAL(3,1) NOT NULL,
  status ENUM('Zerado','Jogando','Na fila') NOT NULL DEFAULT 'Na fila',
  descricao VARCHAR(255) NULL,
  capa_url VARCHAR(255) NULL,
  CONSTRAINT fk_jogos_genero FOREIGN KEY (genero_id)
    REFERENCES generos(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Usuários do sistema (a senha fica criptografada)
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(30) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO generos (nome) VALUES
('Ação'), ('RPG'), ('Aventura'), ('Estratégia'), ('Terror');

INSERT INTO jogos (titulo, genero_id, nota, status, descricao) VALUES
('Elden Ring', 2, 9.5, 'Zerado', 'Mundo aberto sombrio criado pela FromSoftware.'),
('The Witcher 3', 2, 10.0, 'Jogando', 'Geralt de Rívia em uma história épica e cheia de escolhas.'),
('God of War (2018)', 1, 9.5, 'Zerado', 'Kratos e Atreus na mitologia nórdica.'),
('Hades', 1, 9.0, 'Jogando', 'Roguelike frenético fugindo do submundo grego.'),
('Zelda: Breath of the Wild', 3, 9.5, 'Zerado', 'Exploração livre em Hyrule.'),
('Uncharted 4', 3, 9.0, 'Zerado', 'A última aventura de Nathan Drake.'),
('Age of Empires II', 4, 8.5, 'Na fila', 'Clássico de estratégia em tempo real.'),
('Civilization VI', 4, 8.0, 'Na fila', 'Construa um império através dos séculos.'),
('Resident Evil 4', 5, 9.0, 'Zerado', 'Survival horror com ação intensa.'),
('Silent Hill 2', 5, 8.5, 'Na fila', 'Terror psicológico atmosférico.');