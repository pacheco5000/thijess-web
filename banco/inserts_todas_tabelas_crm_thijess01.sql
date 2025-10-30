-- Inserts para tb_endereco
INSERT INTO tb_endereco (id_Endereco, logradouro, numero, complemento, cidade, cep, bairro, estado) VALUES
(1,'Av. Central','100','Apt 101','São Paulo','01000-000','Centro','SP'),
(2,'Rua das Flores','200','Casa','Rio de Janeiro','20000-000','Jardins','RJ');

-- Inserts para tb_cliente
INSERT INTO tb_cliente (id_Cliente, id_Endereco, nome, cpf, telefone, email, dt_nasc, dt_cadastro, status_cliente, pontos_fidelidade, observacoes) VALUES
(1,1,'Maria Silva','11122233344','(11) 99999-0000','maria@email.com','1990-01-01','2024-01-01','ativo',100,'Cliente fiel'),
(2,2,'João Souza','55566677788','(21) 98888-0000','joao@email.com','1985-05-10','2024-02-01','potencial',50,'Novo cliente');

-- Inserts para tb_funcionario
INSERT INTO tb_funcionario (id_Funcionario, id_Endereco, nome, cpf, telefone, email, dt_admissao, salario, cargo) VALUES
(1,1,'Carlos Mendes','12345678900','(11) 91234-5678','carlos@salao.com','2023-01-01',3000.00,'Cabeleireiro'),
(2,2,'Fernanda Lima','98765432100','(21) 97654-3210','fernanda@salao.com','2023-02-01',3200.00,'Manicure');

-- Inserts para tb_servico
INSERT INTO tb_servico (id_Servico, nome, descricao, preco, carga_horaria) VALUES
(1,'Corte Masculino','Corte de cabelo masculino padrão',50.00,30),
(2,'Pintura Capilar','Coloração profissional',150.00,90);

-- Inserts para tb_agendamentos
INSERT INTO tb_agendamentos (id_Agendamentos, id_Cliente, id_Funcionario, id_Servico, data_hora_agendamento) VALUES
(1,1,1,1,'2025-07-01 10:00:00'),
(2,2,2,2,'2025-07-02 14:00:00');

-- Inserts para tb_feedback
INSERT INTO tb_feedback (id_Feedback, id_Cliente, nota, data_feedback, comentario) VALUES
(1,1,5,'2025-07-01 12:00:00','Excelente atendimento'),
(2,2,4,'2025-07-02 15:00:00','Gostei muito');

-- Inserts para tb_fidelidade
INSERT INTO tb_fidelidade (id_Fidelidade, nome, descricao, pontos_por_real, pontos_por_servico, preco) VALUES
(1,'Plano Bronze','Acumula 1 ponto por real',1.00,5,0.00),
(2,'Plano Prata','Acumula 2 pontos por real',2.00,10,49.90);

-- Inserts para tb_promocoes
INSERT INTO tb_promocoes (id, nome, descricao, desconto_percentual, data_inicio, data_fim, ativa, produto_id, categoria_id, data_criacao, data_atualizacao) VALUES
(1,'Promo Corte','Desconto em cortes',10.00,'2025-07-01','2025-07-10',1,NULL,NULL,NOW(),NOW());

-- Inserts para tb_transacoes
INSERT INTO tb_transacoes (id_Transacoes, id_Cliente, id_Servico, id_Agendamentos, data_conclusao, valor_final, satisfacao, pontos_gerados) VALUES
(1,1,1,1,'2025-07-01 12:00:00',45.00,'5',45),
(2,2,2,2,'2025-07-02 16:00:00',135.00,'4',135);

-- Inserts para tb_usuario
INSERT INTO tb_usuario (id_usuario, nome, email, senha, cpf, data_nascimento, genero, telefone, nivel_acesso, foto_perfil, id_endereco, data_cadastro, ultimo_acesso, ativo, notificacoes_email, lembretes_agendamento, tema_preferido) VALUES
(1,'Administrador','admin@crm.com','$2y$10$exemplohash1','12312312300','1990-01-01','masculino','(11)91234-5678','administrador',NULL,1,NOW(),NOW(),1,1,1,'claro'),
(2,'Usuário','usuario@crm.com','$2y$10$exemplohash2','32132132100','1992-02-02','feminino','(21)97654-3210','profissional',NULL,2,NOW(),NOW(),1,1,1,'escuro');