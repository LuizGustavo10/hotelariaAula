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

CREATE TABLE estado(
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    nome TEXT,
    sigla CHAR(2)
);

INSERT INTO estado(nome, sigla) VALUES
("Paraná","PR"),
("São Paulo","SP"),
("Acre","AC"),
("Alagoas","AL");

CREATE TABLE cidade(
    id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    nome TEXT,
    cep VARCHAR(15),
    estado INT NOT NULL,
    FOREIGN KEY (estado) REFERENCES estado(id)
);
INSERT INTO cidade(nome, cep, estado) VALUES
("Nova Londrina", "87970-000", 1),
("Rio Branco", "99970-000", 3);

CREATE TABLE hospede(
    id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    nome TEXT,
    cpf VARCHAR(15),
    email VARCHAR(20),
    telefone VARCHAR(20),
    data_nasc DATE,
    obs TEXT,
    endereco, VARCHAR(20),
    cidade INT NOT NULL,
    FOREIGN KEY (cidade) REFERENCES cidade(id)
);

INSERT INTO hospede (nome, cpf, email, telefone, data_nasc, obs, endereco, cidade) VALUES 
("Mucci","125.543.349-28","mucci@gmail.com","44988442211","2004.02.03",
"Ele é o cara","Rua Laranjeiras", 1);

CREATE TABLE quarto(
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    numero VARCHAR(10) NOT NULL,
    tipo VARCHAR(30),
    status VARCHAR(20),
    valor_diario DECIMAL(10,2) NOT NULL,
    obs TEXT
);

INSERT INTO quarto(numero, tipo, status, valor_diario, obs) VALUES
("1050", "Luxo", "Disponível", 250.00, "1 cama de casal, vista panorâmica"),
("2060", "Básico", "Manutenção", 150.00, "2 cama de solteiro");
CREATE TABLE reserva(
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    hospede_id INT NOT NULL,
    FOREIGN KEY (hospede_id) REFERENCES hospede(id),
    quarto_id INT NOT NULL,
    FOREIGN KEY (quarto_id) REFERENCES quarto(id),
    data_checkin DATE,
    data_checkout DATE,
    valor_total DECIMAL(10,2)
);
INSERT INTO reserva(hospede_id, quarto_id, data_checkin, data_checkout, valor_total) VALUES
(1, 1, "2026-02-04", "2026-02-06", 400.00);

CREATE TABLE pagamento(
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    reserva_id INT NOT NULL,
    FOREIGN KEY (reserva_id) REFERENCES reserva(id),
    valor DECIMAL(10,2),
    data DATE,
    forma_pagamento VARCHAR(50)
);
INSERT INTO pagamento(reserva_id, valor, data, forma_pagamento) VALUES
(1, 400.00, "2026-02-04","pix");




