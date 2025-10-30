-- Inserts para tb_endereco
INSERT INTO tb_endereco (id_Endereco, logradouro, numero, complemento, cidade, cep, bairro, estado) VALUES
(1,'Avenida Paulista','1000','Sala 101','São Paulo','01310-100','Bela Vista','SP'),
(2,'Rua Oscar Freire','500','Loja 2','São Paulo','01426-001','Jardins','SP'),
(3,'Alameda Santos','200','Conjunto 301','São Paulo','01418-000','Cerqueira César','SP'),
(4,'Rua Augusta','1500','Andar 3','São Paulo','01305-100','Consolação','SP'),
(5,'Rua Haddock Lobo','300','Casa 2','São Paulo','01414-000','Jardim Paulista','SP'),
(6,'Rua Bela Cintra','800','Sala 501','São Paulo','01415-000','Consolação','SP'),
(7,'Alameda Jaú','600','Loja 4','São Paulo','01420-000','Jardim Paulista','SP');

-- Inserts para tb_cliente
INSERT INTO tb_cliente (id_Cliente, id_Endereco, nome, cpf, telefone, email, dt_nasc, dt_cadastro, status_cliente, pontos_fidelidade, observacoes) VALUES
(1,1,'Ana Carolina Silva','12345678901','(11) 99999-8888','ana.silva@email.com','1985-04-12','2022-01-15','ativo',350,'Prefere produtos veganos'),
(2,2,'Bianca Oliveira Santos','23456789012','(11) 98888-7777','bianca.oliveira@email.com','1990-07-25','2022-02-20','ativo',520,'Alérgica a alguns componentes químicos'),
(3,3,'Carolina Ferreira Costa','34567890123','(11) 97777-6666','carolina.costa@email.com','1992-11-03','2022-03-10','ativo',780,'Faz tratamentos mensais'),
(4,4,'Daniela Rodrigues Alves','45678901234','(11) 96666-5555','daniela.alves@email.com','1988-02-19','2022-04-05','ativo',420,'Noiva em 2024'),
(5,5,'Eduarda Pereira Lima','56789012345','(11) 95555-4444','eduarda.lima@email.com','1995-09-30','2022-05-12','ativo',650,'Gosta de cores vibrantes');

-- Inserts para tb_funcionario
INSERT INTO tb_funcionario (id_Funcionario, id_Endereco, nome, cpf, telefone, email, dt_admissao, salario, cargo) VALUES
(1,1,'Camila Almeida Santos','333.444.555-66','(11) 96666-7777','camila.santos@salao.com','2020-03-15',4500.00,'Cabeleireira Senior'),
(2,2,'Fernanda Costa Lima','444.555.666-77','(11) 95555-6666','fernanda.lima@salao.com','2019-05-22',3800.00,'Colorista'),
(3,3,'Juliana Oliveira Pereira','555.666.777-88','(11) 94444-5555','juliana.pereira@salao.com','2021-01-10',3200.00,'Manicure e Pedicure');

-- Inserts para tb_servico
INSERT INTO tb_servico (id_Servico, nome, descricao, preco, carga_horaria) VALUES
(1,'Corte Feminino Premium','Corte personalizado com análise de visagismo e finalização profissional',120.00,60),
(2,'Coloração Global','Coloração completa com tonalizante profissional',180.00,120),
(3,'Mechas Californianas','Técnica de mechas que clareia gradualmente as pontas',300.00,180),
(4,'Tratamento Capilar VIP','Hidratação intensiva com produtos luxo e terapia térmica',220.00,90);

-- Inserts para tb_agendamentos
INSERT INTO tb_agendamentos (id_Agendamentos, id_Cliente, id_Funcionario, id_Servico, data_hora_agendamento) VALUES
(1,1,1,1,'2025-06-30 12:00:00'),
(2,2,2,2,'2025-07-01 12:00:00'),
(3,3,3,3,'2025-07-02 15:00:00'),
(4,4,1,2,'2025-07-03 10:00:00'),
(5,5,2,4,'2025-07-04 14:30:00');