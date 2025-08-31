CREATE DATABASE IF NOT EXISTS loja_discos;
USE loja_discos;

-- Tabela de usuários (autenticação)
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL
);

-- Tabela de gêneros musicais (categorias)
CREATE TABLE generos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  genero VARCHAR(100) NOT NULL
);

-- Tabela de discos
CREATE TABLE discos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(150) NOT NULL,
  artista VARCHAR(100) NOT NULL,
  id_genero INT NOT NULL,
  preco DECIMAL(10,2) NOT NULL,
  disponibilidade ENUM('disponivel', 'indisponivel') NOT NULL,
  descricao TEXT,
  FOREIGN KEY (id_genero) REFERENCES generos(id)
    ON DELETE CASCADE ON UPDATE CASCADE
);

-- Gêneros musicais
INSERT INTO generos (genero) VALUES
('Rock'),
('Pop'),
('Jazz'),
('MPB'),
('Hip-Hop');

-- Usuário administrador
INSERT INTO usuarios (nome, email, senha) VALUES
('Admin', 'admin@lojadiscos.com', '1234'); -- Recomendo usar hash

-- Discos
INSERT INTO discos (titulo, artista, id_genero, preco, disponibilidade, descricao) VALUES
('Abbey Road', 'The Beatles', 1, 129.90, 'disponivel', 'Clássico do rock britânico'),
('Thriller', 'Michael Jackson', 2, 99.90, 'disponivel', 'Álbum mais vendido da história'),
('Kind of Blue', 'Miles Davis', 3, 89.90, 'indisponivel', 'Obra-prima do jazz');
