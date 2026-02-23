create database expotify;
use expotify;

CREATE TABLE jogador (
    id_jogador INT AUTO_INCREMENT PRIMARY KEY,
    nome_jogador VARCHAR(100) NOT NULL
);

CREATE TABLE respostas (
    id_resposta INT AUTO_INCREMENT PRIMARY KEY,
    id_jogador INT NOT NULL,
    acertos INT NOT NULL,
    total_questoes INT NOT NULL,
    tipoMus VARCHAR(225) NOT NULL,
    FOREIGN KEY (id_jogador) REFERENCES jogador(id_jogador)
);

SELECT j.nome_jogador, r.tipoMus, SUM(r.acertos) AS total_acertos
FROM jogador j
JOIN respostas r ON j.id_jogador = r.id_jogador
GROUP BY j.id_jogador, r.tipoMus
ORDER BY total_acertos DESC;