CREATE TABLE usuario(
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    nome VARCHAR(45),
    cpf VARCHAR(15),
    email VARCHAR(45),
    senha VARCHAR(45)
);

INSERT INTO usuario(nome, cpf, email, senha) VALUES
("Leonan", "123.123.123-12", "leo@gmail.com", "123"),
("Rafael", "123.592.491-10", "raf@gmail.com", "312"),
("Admin" , "111.111.111-11", "admin@gmail.com", "222"),
("Guilherme", "456.456.456-45", "gui@gmail.com", "333");