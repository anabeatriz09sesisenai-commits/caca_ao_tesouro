CREATE DATABASE IF NOT EXISTS caca_tesouro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE caca_tesouro;

CREATE TABLE IF NOT EXISTS usuarios (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(100) NOT NULL,
 apelido VARCHAR(40) NOT NULL UNIQUE,
 email VARCHAR(150) NOT NULL UNIQUE,
 senha VARCHAR(255) NOT NULL,
 perfil ENUM('admin','jogador') NOT NULL DEFAULT 'jogador',
 criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS jogos (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(100) NOT NULL,
 descricao TEXT,
 tamanho TINYINT UNSIGNED NOT NULL,
 tesouros TINYINT UNSIGNED NOT NULL,
 escavacoes SMALLINT UNSIGNED NOT NULL,
 ativo TINYINT(1) NOT NULL DEFAULT 1,
 criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS partidas (
 id INT AUTO_INCREMENT PRIMARY KEY,
 usuario_id INT NOT NULL,
 jogo_id INT NOT NULL,
 pontos INT NOT NULL DEFAULT 0,
 tesouros_encontrados TINYINT UNSIGNED NOT NULL DEFAULT 0,
 escavacoes_restantes SMALLINT UNSIGNED NOT NULL DEFAULT 0,
 data_partida DATETIME NOT NULL,
 CONSTRAINT fk_partida_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
 CONSTRAINT fk_partida_jogo FOREIGN KEY (jogo_id) REFERENCES jogos(id) ON DELETE CASCADE,
 INDEX idx_partida_ranking (pontos,data_partida)
) ENGINE=InnoDB;

-- Acesso inicial do administrador: admin@cacaotesouro.local / Pirata@2026
-- Troque a senha depois do primeiro acesso.
INSERT IGNORE INTO usuarios (nome,apelido,email,senha,perfil) VALUES
('Administrador','Capitão','admin@cacaotesouro.local','$2y$12$5ArIiCPp0QzjUqtenwoXDexhvAz.HmQxXm33gWNkmceNbXWZ6pQ4W','admin');

INSERT IGNORE INTO usuarios (nome,apelido,email,senha,perfil) VALUES
('Jogador de Teste','MarujoTeste','jogador@cacaotesouro.local','$2y$12$ePVLMS8Iw8VEYKk53JHBbeJGHGVwuieS6j4Mslx7x8HR7KQ1QKyAG','jogador');

INSERT INTO jogos (nome,descricao,tamanho,tesouros,escavacoes,ativo)
SELECT 'Ilha da Caveira','Uma ilha cheia de segredos para os piratas iniciantes.',6,2,14,1
WHERE NOT EXISTS (SELECT 1 FROM jogos WHERE nome='Ilha da Caveira');
INSERT INTO jogos (nome,descricao,tamanho,tesouros,escavacoes,ativo)
SELECT 'Ilha do Papagaio','Mais areia, mais pistas e três tesouros escondidos.',8,3,20,1
WHERE NOT EXISTS (SELECT 1 FROM jogos WHERE nome='Ilha do Papagaio');
INSERT INTO jogos (nome,descricao,tamanho,tesouros,escavacoes,ativo)
SELECT 'Ilha do Tubarão','O desafio definitivo para os grandes capitães.',10,5,25,1
WHERE NOT EXISTS (SELECT 1 FROM jogos WHERE nome='Ilha do Tubarão');
