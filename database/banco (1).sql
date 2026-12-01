CREATE DATABASE IF NOT EXISTS controle_frota;

	USE controle_frota;

	CREATE TABLE IF NOT EXISTS usuario (

		id_usuario INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
		nome_usuario VARCHAR(100) NOT NULL,
		email_usuario VARCHAR(100) NOT NULL UNIQUE,
		senha_usuario VARCHAR(255) NOT NULL,
		perfil VARCHAR(50) NOT NULL

	);

	CREATE TABLE IF NOT EXISTS categoria (

		id_categoria INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
		nome_categoria VARCHAR(100) NOT NULL,
		descricao_categoria VARCHAR(255)

	);

	CREATE TABLE IF NOT EXISTS avioes (

		id_avioes INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
		prefixo VARCHAR(10) NOT NULL UNIQUE,
		nome_avioes VARCHAR(100) NOT NULL,
		descricao_avioes VARCHAR(255),
		capacidade INT NOT NULL,
		status_avioes VARCHAR(30) NOT NULL,
		id_categoria INT NOT NULL,
		FOREIGN KEY (id_categoria) REFERENCES categoria (id_categoria)

	);

	CREATE TABLE IF NOT EXISTS manutencao (

		id_manutencao INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
		data_manutencao DATETIME NOT NULL,
		descricao_manutencao VARCHAR(255),
		tipo VARCHAR(30),
		status VARCHAR(30),
		id_avioes INT NOT NULL,
		FOREIGN KEY (id_avioes) REFERENCES avioes (id_avioes)

	);

	CREATE TABLE IF NOT EXISTS aeroporto (

		id_aeroporto INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
		nome_aeroporto VARCHAR(100) NOT NULL,
		codigo_iata VARCHAR(3) NOT NULL UNIQUE,
		cidade VARCHAR(100) NOT NULL,
		estado VARCHAR(50),
		pais VARCHAR(50) NOT NULL

	);

	CREATE TABLE IF NOT EXISTS voo (

		id_voo INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
		codigo_voo VARCHAR(10) NOT NULL UNIQUE,
		id_origem INT NOT NULL,
		id_destino INT NOT NULL,
		data_partida DATETIME NOT NULL,
		data_chegada DATETIME NOT NULL,
		preco_voo DECIMAL(10,2) NOT NULL,
		status_voo VARCHAR(30) NOT NULL,
		id_avioes INT NOT NULL,
		FOREIGN KEY (id_origem) REFERENCES aeroporto (id_aeroporto),
		FOREIGN KEY (id_destino) REFERENCES aeroporto (id_aeroporto),
		FOREIGN KEY (id_avioes) REFERENCES avioes (id_avioes)

	);

	CREATE TABLE IF NOT EXISTS passagem (

		id_passagem INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
		data_compra DATETIME NOT NULL,
		status_compra VARCHAR(30),
		assento VARCHAR(10),
		valor_passagem DECIMAL(10,2),
		id_usuario INT NOT NULL,
		id_voo INT NOT NULL,
		UNIQUE (id_voo, assento),
		FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario),
		FOREIGN KEY (id_voo) REFERENCES voo (id_voo)

	);

	-- senha de todos os usuarios: senha123
	INSERT INTO usuario (nome_usuario, email_usuario, senha_usuario, perfil) VALUES
	('Dorival Camara Filho', 'dorival@gmail.com', '$2y$10$DoSAHz3/yYKMugY.IuC69OEUsUewOScEvsw99dQcZJ6v10vlAZItC', 'Administrador'),
	('Gustavo', 'gustavo@gmail.com', '$2y$10$DoSAHz3/yYKMugY.IuC69OEUsUewOScEvsw99dQcZJ6v10vlAZItC', 'Administrador'),
	('Felipe Mazalli', 'felipe@gmail.com', '$2y$10$DoSAHz3/yYKMugY.IuC69OEUsUewOScEvsw99dQcZJ6v10vlAZItC', 'Cliente'),
	('Murilo Souza', 'murilo@gmail.com', '$2y$10$DoSAHz3/yYKMugY.IuC69OEUsUewOScEvsw99dQcZJ6v10vlAZItC', 'Cliente'),
	('David Peres', 'david@gmail.com', '$2y$10$DoSAHz3/yYKMugY.IuC69OEUsUewOScEvsw99dQcZJ6v10vlAZItC', 'Cliente'),
	('Lucas Henrique', 'lucas@gmail.com', '$2y$10$DoSAHz3/yYKMugY.IuC69OEUsUewOScEvsw99dQcZJ6v10vlAZItC', 'Cliente'),
	('Davi Neris', 'neris@gmail.com', '$2y$10$DoSAHz3/yYKMugY.IuC69OEUsUewOScEvsw99dQcZJ6v10vlAZItC', 'Cliente'),
	('Pietro Marques', 'pietro@gmail.com', '$2y$10$DoSAHz3/yYKMugY.IuC69OEUsUewOScEvsw99dQcZJ6v10vlAZItC', 'Cliente'),
	('Heder Souza', 'heder@gmail.com', '$2y$10$DoSAHz3/yYKMugY.IuC69OEUsUewOScEvsw99dQcZJ6v10vlAZItC', 'Cliente');

	INSERT INTO categoria (nome_categoria, descricao_categoria) VALUES
	('Comercial Jato', 'Aviões a jato para voos de passageiros'),
	('Regional Turboélice', 'Aeronaves menores para pistas curtas e voos regionais'),
	('Carga', 'Aeronaves adaptadas exclusivamente para transporte de mercadorias');

	INSERT INTO avioes (prefixo, nome_avioes, descricao_avioes, capacidade, status_avioes, id_categoria) VALUES
	('PR-GXA', 'Boeing 737-800', 'Jato de corredor único, muito usado em rotas nacionais', 186, 'Ativo', 1),
	('PR-GXB', 'Boeing 737-800', 'Jato de corredor único, muito usado em rotas nacionais', 186, 'Ativo', 1),
	('PS-DRM', 'Boeing 787-9 Dreamliner', 'Jato de longo alcance e alta tecnologia', 296, 'Ativo', 1),
	('PS-ALA', 'Airbus A350-1000', 'Jato moderno para voos intercontinentais', 350, 'Em Manutenção', 1),
	('PR-ATR', 'ATR 72-600', 'Turboélice regional usado em rotas do interior', 70, 'Ativo', 2),
	('PR-DSH', 'Dash 8-Q400', 'Turboélice regional de alta velocidade', 78, 'Em Manutenção', 2),
	('PR-CGA', 'Airbus A330-200F', 'Cargueiro moderno para rotas internacionais', 0, 'Ativo', 3),
	('PR-CGB', 'Boeing 747-8F', 'Um dos maiores cargueiros do mundo', 0, 'Ativo', 3);

	INSERT INTO manutencao (data_manutencao, descricao_manutencao, tipo, status, id_avioes) VALUES
	('2026-10-20 08:00:00', 'Troca dos pneus do trem de pouso principal', 'Corretiva', 'Concluída', 1),
	('2026-10-25 22:00:00', 'Revisão obrigatória de 500 horas de voo dos motores', 'Preventiva', 'Em Andamento', 4),
	('2026-10-26 16:00:00', 'Troca das hastes, molas e conjuntos do trem de pouso', 'Corretiva', 'Concluída', 8),
	('2026-10-28 14:00:00', 'Inspeção da turbina e manutenção da câmara de combustão', 'Preventiva', 'Em Andamento', 6);

	INSERT INTO aeroporto (nome_aeroporto, codigo_iata, cidade, estado, pais) VALUES
	('Aeroporto de Congonhas', 'CGH', 'São Paulo', 'São Paulo', 'Brasil'),
	('Aeroporto Internacional de Brasília', 'BSB', 'Brasília', 'Distrito Federal', 'Brasil'),
	('Aeroporto Internacional do Galeão', 'GIG', 'Rio de Janeiro', 'Rio de Janeiro', 'Brasil'),
	('Aeroporto Internacional de Confins', 'CNF', 'Belo Horizonte', 'Minas Gerais', 'Brasil'),
	('Aeroporto Internacional de Viracopos', 'VCP', 'Campinas', 'São Paulo', 'Brasil'),
	('Aeroporto Internacional do Recife', 'REC', 'Recife', 'Pernambuco', 'Brasil'),
	('Aeroporto Internacional de Porto Alegre', 'POA', 'Porto Alegre', 'Rio Grande do Sul', 'Brasil'),
	('Aeroporto Internacional de Fortaleza', 'FOR', 'Fortaleza', 'Ceará', 'Brasil'),
	('Aeroporto Internacional de Curitiba', 'CWB', 'São José dos Pinhais', 'Paraná', 'Brasil');

	INSERT INTO voo (codigo_voo, id_origem, id_destino, data_partida, data_chegada, preco_voo, status_voo, id_avioes) VALUES
	('JC1001', 1, 2, '2026-11-10 07:00:00', '2026-11-10 08:45:00', 489.90, 'Programado', 1),
	('JC1002', 2, 1, '2026-11-10 10:00:00', '2026-11-10 11:45:00', 459.90, 'Programado', 1),
	('JC2001', 3, 6, '2026-11-11 09:00:00', '2026-11-11 12:00:00', 699.90, 'Programado', 2),
	('JC2002', 6, 3, '2026-11-11 14:00:00', '2026-11-11 17:00:00', 689.90, 'Programado', 2),
	('JC3001', 5, 4, '2026-11-12 13:00:00', '2026-11-12 14:10:00', 329.90, 'Programado', 5),
	('JC4001', 3, 8, '2026-11-14 22:00:00', '2026-11-15 01:30:00', 899.90, 'Programado', 3),
	('JC5001', 9, 1, '2026-10-25 18:00:00', '2026-10-25 19:00:00', 299.90, 'Concluído', 2),
	('JC5002', 1, 9, '2026-10-26 08:00:00', '2026-10-26 09:00:00', 289.90, 'Cancelado', 1);

	INSERT INTO passagem (data_compra, status_compra, assento, valor_passagem, id_usuario, id_voo) VALUES
	('2026-10-20 10:15:00', 'Confirmada', '12A', 489.90, 3, 1),
	('2026-10-20 10:20:00', 'Confirmada', '12B', 489.90, 4, 1),
	('2026-10-22 15:00:00', 'Reservada', '03C', 459.90, 5, 2),
	('2026-10-23 09:30:00', 'Confirmada', '18F', 699.90, 6, 3),
	('2026-10-24 11:00:00', 'Cancelada', NULL, 689.90, 7, 4),
	('2026-10-25 20:00:00', 'Confirmada', '07A', 329.90, 8, 5),
	('2026-10-26 08:45:00', 'Reservada', '22K', 899.90, 9, 6),
	('2026-10-15 14:00:00', 'Confirmada', '05A', 299.90, 3, 7),
	('2026-10-18 16:30:00', 'Cancelada', NULL, 289.90, 4, 8);