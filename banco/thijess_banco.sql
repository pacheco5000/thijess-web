-- Criação do banco
DROP DATABASE IF EXISTS crm_thijess01;
CREATE DATABASE crm_thijess01 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE crm_thijess01;

-- Tabela: tb_endereco
CREATE TABLE tb_endereco (
  id_Endereco INT AUTO_INCREMENT PRIMARY KEY,
  logradouro VARCHAR(255) NOT NULL,
  numero VARCHAR(10),
  complemento VARCHAR(15),
  cidade VARCHAR(50) NOT NULL,
  cep VARCHAR(16) NOT NULL,
  bairro VARCHAR(80) NOT NULL,
  estado VARCHAR(100) NOT NULL
);

-- Tabela: tb_cliente
CREATE TABLE tb_cliente (
  id_Cliente INT AUTO_INCREMENT PRIMARY KEY,
  id_Endereco INT,
  nome VARCHAR(150) NOT NULL,
  cpf VARCHAR(14) NOT NULL UNIQUE,
  telefone VARCHAR(15) NOT NULL,
  email VARCHAR(100) NOT NULL,
  dt_nasc DATE NOT NULL,
  dt_cadastro DATE NOT NULL,
  status_cliente ENUM('ativo','inativo','potencial') DEFAULT 'ativo',
  pontos_fidelidade INT DEFAULT 0,
  observacoes VARCHAR(250),
  FOREIGN KEY (id_Endereco) REFERENCES tb_endereco(id_Endereco)
);

-- Tabela: tb_funcionario
CREATE TABLE tb_funcionario (
  id_Funcionario INT AUTO_INCREMENT PRIMARY KEY,
  id_Endereco INT,
  nome VARCHAR(150) NOT NULL,
  cpf VARCHAR(14) NOT NULL UNIQUE,
  telefone VARCHAR(15) NOT NULL,
  email VARCHAR(100) NOT NULL,
  dt_admissao DATE NOT NULL,
  salario DECIMAL(10,2) NOT NULL,
  cargo VARCHAR(50) NOT NULL,
  FOREIGN KEY (id_Endereco) REFERENCES tb_endereco(id_Endereco)
);

-- Tabela: tb_servico
CREATE TABLE tb_servico (
  id_Servico INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  descricao TEXT NOT NULL,
  preco DECIMAL(10,2) NOT NULL,
  carga_horaria INT NOT NULL
);

-- Tabela: tb_agendamentos
CREATE TABLE tb_agendamentos (
  id_Agendamentos INT AUTO_INCREMENT PRIMARY KEY,
  id_Cliente INT,
  id_Funcionario INT,
  id_Servico INT,
  data_hora_agendamento DATETIME,
  FOREIGN KEY (id_Cliente) REFERENCES tb_cliente(id_Cliente),
  FOREIGN KEY (id_Funcionario) REFERENCES tb_funcionario(id_Funcionario),
  FOREIGN KEY (id_Servico) REFERENCES tb_servico(id_Servico)
);

-- Tabela: tb_feedback
CREATE TABLE tb_feedback (
  id_Feedback INT AUTO_INCREMENT PRIMARY KEY,
  id_Cliente INT,
  nota INT CHECK (nota BETWEEN 1 AND 5),
  data_feedback DATETIME DEFAULT CURRENT_TIMESTAMP,
  comentario TEXT,
  FOREIGN KEY (id_Cliente) REFERENCES tb_cliente(id_Cliente)
);

-- Tabela: tb_fidelidade
CREATE TABLE tb_fidelidade (
  id_Fidelidade INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  descricao TEXT NOT NULL,
  pontos_por_real DECIMAL(5,2),
  pontos_por_servico INT,
  preco DECIMAL(10,2) NOT NULL
);

-- Tabela: tb_promocoes
CREATE TABLE tb_promocoes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  descricao TEXT,
  desconto_percentual DECIMAL(5,2) NOT NULL,
  data_inicio DATE NOT NULL,
  data_fim DATE NOT NULL,
  ativa TINYINT DEFAULT 1,
  produto_id INT,
  categoria_id INT,
  data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela: tb_transacoes
CREATE TABLE tb_transacoes (
  id_Transacoes INT AUTO_INCREMENT PRIMARY KEY,
  id_Cliente INT,
  id_Servico INT,
  id_Agendamentos INT,
  data_conclusao DATETIME DEFAULT CURRENT_TIMESTAMP,
  valor_final DECIMAL(10,2),
  satisfacao ENUM('1','2','3','4','5'),
  pontos_gerados INT,
  FOREIGN KEY (id_Cliente) REFERENCES tb_cliente(id_Cliente),
  FOREIGN KEY (id_Servico) REFERENCES tb_servico(id_Servico),
  FOREIGN KEY (id_Agendamentos) REFERENCES tb_agendamentos(id_Agendamentos)
);

-- Tabela: tb_usuario
CREATE TABLE tb_usuario (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  cpf VARCHAR(14) UNIQUE,
  data_nascimento DATE,
  genero ENUM('masculino','feminino','outro'),
  telefone VARCHAR(15),
  nivel_acesso ENUM('administrador','gerente','profissional','recepcionista') NOT NULL,
  foto_perfil VARCHAR(255),
  id_endereco INT,
  data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP,
  ultimo_acesso DATETIME,
  ativo TINYINT(1) DEFAULT 1,
  notificacoes_email TINYINT(1) DEFAULT 1,
  lembretes_agendamento TINYINT(1) DEFAULT 1,
  tema_preferido ENUM('claro','escuro','sistema') DEFAULT 'claro',
  FOREIGN KEY (id_endereco) REFERENCES tb_endereco(id_Endereco)
);

-- (Opcional) Você pode colar os blocos de INSERTs a seguir separadamente, se quiser que eu gere o INSERT de todos os dados também, é só pedir que eu separo por categoria (endereços, clientes, funcionários, etc).
