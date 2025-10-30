-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 29/07/2025 às 04:06
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `crm_thijess01`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_agendamentos`
--

CREATE TABLE `tb_agendamentos` (
  `id_Agendamentos` int(11) NOT NULL,
  `id_Cliente` int(11) DEFAULT NULL,
  `id_Funcionario` int(11) DEFAULT NULL,
  `id_Servico` int(11) DEFAULT NULL,
  `data_hora_agendamento` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_agendamentos`
--

INSERT INTO `tb_agendamentos` VALUES
(45, 2, 2, 13, '2025-06-30 12:00:00'),
(47, 1, 1, 14, '2025-07-01 12:00:00'),
(48, 1, 1, 14, '2025-07-01 12:00:00'),
(49, 1, 1, 14, '2025-07-02 15:00:00'),
(50, 1, 1, 14, '2025-07-01 12:00:00'),
(51, 1, 1, 14, '2025-07-01 16:00:00'),
(52, 1, 1, 14, '2025-06-30 18:00:00'),
(53, 2, 2, 13, '2025-06-30 00:00:00'),
(54, 1, 1, 14, '2025-07-01 18:00:00'),
(55, 1, 1, 1, '2025-07-13 10:30:15'),
(56, 2, 2, 2, '2025-07-13 11:30:15'),
(57, 3, 3, 3, '2025-07-13 12:30:15'),
(58, 1, 1, 4, '2025-07-13 13:30:15'),
(59, 1, 1, 14, '2025-07-22 12:00:00'),
(60, 1, 1, 14, '2025-07-19 18:00:00'),
(61, 1, NULL, 1, '2025-07-04 10:00:00'),
(62, 2, NULL, 2, '2025-07-09 14:00:00'),
(63, 3, NULL, 3, '2025-07-12 16:00:00'),
(64, 4, NULL, 4, '2025-07-17 11:00:00'),
(65, 5, NULL, 5, '2025-07-18 13:00:00'),
(66, 1, NULL, 1, '2025-07-19 09:00:00'),
(67, 2, NULL, 2, '2025-07-19 11:00:00'),
(68, 3, NULL, 3, '2025-07-19 15:00:00'),
(69, 4, NULL, 4, '2025-07-20 10:00:00'),
(70, 5, NULL, 5, '2025-07-21 14:00:00'),
(71, 1, NULL, 1, '2025-07-22 09:00:00'),
(72, 2, NULL, 2, '2025-07-24 13:00:00'),
(73, 3, NULL, 3, '2025-07-25 11:00:00'),
(74, 1, 1, 14, '2025-07-26 08:00:00'),
(75, 3, 7, 11, '2025-07-30 12:00:00'),
(76, 4, 8, 13, '2025-07-29 14:00:00'),
(77, 5, 3, 7, '2025-07-29 16:00:00');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_chat_mensagens`
--

CREATE TABLE `tb_chat_mensagens` (
  `id_mensagem` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `numero_telefone` varchar(20) NOT NULL,
  `mensagem` text NOT NULL,
  `origem` enum('cliente','sistema') NOT NULL,
  `data_envio` datetime DEFAULT current_timestamp(),
  `status` enum('enviado','recebido','falha') DEFAULT 'recebido',
  `lido` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_chat_mensagens`
--

INSERT INTO `tb_chat_mensagens` VALUES
(1, 1, '5511987654321', 'Olá, posso agendar um corte amanhã?', 'cliente', '2025-07-27 19:55:14', 'recebido', 0),
(2, 1, '5511987654321', 'Claro! Temos horários disponíveis às 10h e 15h.', 'sistema', '2025-07-27 19:55:14', 'enviado', 1),
(3, 2, '5511998887777', 'Quais promoções estão ativas hoje?', 'cliente', '2025-07-27 19:55:14', 'recebido', 0),
(4, 2, '5511998887777', 'Temos 20% de desconto em coloração nesta semana!', 'sistema', '2025-07-27 19:55:14', 'enviado', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_cliente`
--

CREATE TABLE `tb_cliente` (
  `id_Cliente` int(11) NOT NULL,
  `id_Endereco` int(11) DEFAULT NULL,
  `nome` varchar(150) NOT NULL,
  `cpf` varchar(14) NOT NULL,
  `telefone` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `dt_nasc` date NOT NULL,
  `dt_cadastro` date NOT NULL,
  `status_cliente` enum('ativo','inativo','potencial') DEFAULT 'ativo',
  `pontos_fidelidade` int(11) DEFAULT 0,
  `observacoes` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_cliente`
--

INSERT INTO `tb_cliente` VALUES
(1, 1, 'Ana Carolina Silva', '12345678901', '(11) 99999-8888', 'ana.silva@email.com', '1985-04-12', '2022-01-15', 'ativo', 350, 'Prefere produtos veganos'),
(2, 2, 'Bianca Oliveira Santos', '23456789012', '(11) 98888-7777', 'bianca.oliveira@email.com', '1990-07-25', '2022-02-20', 'ativo', 520, 'Alérgica a alguns componentes químicos'),
(3, 3, 'Carolina Ferreira Costa', '34567890123', '(11) 97777-6666', 'carolina.costa@email.com', '1992-11-03', '2022-03-10', 'ativo', 780, 'Faz tratamentos mensais'),
(4, 4, 'Daniela Rodrigues Alves', '45678901234', '(11) 96666-5555', 'daniela.alves@email.com', '1988-02-19', '2022-04-05', 'ativo', 420, 'Noiva em 2024'),
(5, 5, 'Eduarda Pereira Lima', '56789012345', '(11) 95555-4444', 'eduarda.lima@email.com', '1995-09-30', '2022-05-12', 'ativo', 650, 'Gosta de cores vibrantes'),
(6, 6, 'Fernanda Souza Gomes', '67890123456', '(11) 94444-3333', 'fernanda.gomes@email.com', '1983-12-08', '2022-06-18', 'ativo', 290, 'Prefere horários matutinos'),
(7, 7, 'Gabriela Martins Rocha', '78901234567', '(11) 93333-2222', 'gabriela.rocha@email.com', '1991-05-15', '2022-07-22', 'potencial', 150, 'Primeira visita em julho/2022'),
(8, 8, 'Helena Barbosa Castro', '89012345678', '(11) 92222-1111', 'helena.castro@email.com', '1979-08-22', '2022-08-30', 'ativo', 880, 'Cliente VIP - fiel há 5 anos'),
(9, 9, 'Isabela Nunes Dias', '90123456789', '(11) 91111-0000', 'isabela.dias@email.com', '1994-03-10', '2022-09-05', 'ativo', 430, 'Gosta de inovações'),
(10, 10, 'Juliana Ramos Teixeira', '01234567890', '(11) 90000-9999', 'juliana.teixeira@email.com', '1987-06-17', '2022-10-15', 'inativo', 210, 'Não retorna desde dez/2022'),
(11, 11, 'Larissa Cunha Mendes', '11122233344', '(11) 98888-9999', 'larissa.mendes@email.com', '1993-10-05', '2023-01-10', 'ativo', 370, 'Faz alongamento de cílios mensalmente'),
(36, 1, 'Rafael Monteiro', '99988877766', '(11) 91111-2233', 'rafael@email.com', '1990-05-12', '2025-07-13', 'ativo', 100, 'Cliente novo via Instagram'),
(37, 2, 'Vanessa Lima', '88877766655', '(11) 92222-3344', 'vanessa@email.com', '1993-03-08', '2025-07-13', 'ativo', 150, 'Agendamento via WhatsApp'),
(38, 3, 'Diego Santos', '77766655544', '(11) 93333-4455', 'diego@email.com', '1988-12-01', '2025-07-13', 'ativo', 50, 'Indicacao de cliente VIP'),
(44, NULL, 'Ana Souza', '11111111111', '', '', '0000-00-00', '2025-07-18', 'ativo', 0, NULL),
(45, NULL, 'Carlos Silva', '22222222222', '', '', '0000-00-00', '2025-07-14', 'ativo', 0, NULL),
(46, NULL, 'Fernanda Lima', '33333333333', '', '', '0000-00-00', '2025-07-09', 'ativo', 0, NULL),
(47, NULL, 'João Mendes', '44444444444', '', '', '0000-00-00', '2025-06-29', 'ativo', 0, NULL),
(48, NULL, 'Patrícia Oliveira', '55555555555', '', '', '0000-00-00', '2025-07-16', 'ativo', 0, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_endereco`
--

CREATE TABLE `tb_endereco` (
  `id_Endereco` int(11) NOT NULL,
  `logradouro` varchar(255) NOT NULL,
  `numero` varchar(10) DEFAULT NULL,
  `complemento` varchar(15) DEFAULT NULL,
  `cidade` varchar(50) NOT NULL,
  `cep` varchar(16) NOT NULL,
  `bairro` varchar(80) NOT NULL,
  `estado` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_endereco`
--

INSERT INTO `tb_endereco` VALUES
(1, 'Avenida Paulista', '1000', 'Sala 101', 'São Paulo', '01310-100', 'Bela Vista', 'SP'),
(2, 'Rua Oscar Freire', '500', 'Loja 2', 'São Paulo', '01426-001', 'Jardins', 'SP'),
(3, 'Alameda Santos', '200', 'Conjunto 301', 'São Paulo', '01418-000', 'Cerqueira César', 'SP'),
(4, 'Rua Augusta', '1500', 'Andar 3', 'São Paulo', '01305-100', 'Consolação', 'SP'),
(5, 'Rua Haddock Lobo', '300', 'Casa 2', 'São Paulo', '01414-000', 'Jardim Paulista', 'SP'),
(6, 'Rua Bela Cintra', '800', 'Sala 501', 'São Paulo', '01415-000', 'Consolação', 'SP'),
(7, 'Alameda Jaú', '600', 'Loja 4', 'São Paulo', '01420-000', 'Jardim Paulista', 'SP'),
(8, 'Rua Estados Unidos', '400', 'Andar 5', 'São Paulo', '01427-000', 'Jardim América', 'SP'),
(9, 'Rua da Consolação', '2000', 'Sala 10', 'São Paulo', '01302-000', 'Consolação', 'SP'),
(10, 'Rua Pamplona', '300', 'Conjunto 201', 'São Paulo', '01405-000', 'Jardim Paulista', 'SP'),
(11, 'Rua Joaquim Floriano', '72', '3º andar', 'São Paulo', '04534-000', 'Itaim Bibi', 'SP'),
(12, 'Avenida Brigadeiro Faria Lima', '2232', 'Sala 1501', 'São Paulo', '01452-000', 'Jardim Paulistano', 'SP'),
(13, '05', '05', '05', '72238279', 'DF', 'BRASÍLIA', 'SETOR HABITACIONAL PÔR DO SOL (CEILÂNDIA)'),
(14, '05', '05', '05', '72238279', 'DF', 'BRASÍLIA', 'SETOR HABITACIONAL PÔR DO SOL (CEILÂNDIA)'),
(15, '05', '05', '05', '72238279', 'DF', 'BRASÍLIA', 'SETOR HABITACIONAL PÔR DO SOL (CEILÂNDIA)'),
(16, '05', '05', '05', '72238279', 'DF', 'BRASÍLIA', 'SETOR HABITACIONAL PÔR DO SOL (CEILÂNDIA)'),
(17, '05', '05', '05', '72238279', 'DF', 'BRASÍLIA', 'SETOR HABITACIONAL PÔR DO SOL (CEILÂNDIA)'),
(18, '05', '05', '05', '72238279', 'DF', 'BRASÍLIA', 'SETOR HABITACIONAL PÔR DO SOL (CEILÂNDIA)'),
(19, '05', '05', '05', '72238279', 'DF', 'BRASÍLIA', 'SETOR HABITACIONAL PÔR DO SOL (CEILÂNDIA)'),
(20, '05', '05', '05', '72238279', 'DF', 'BRASÍLIA', 'SETOR HABITACIONAL PÔR DO SOL (CEILÂNDIA)'),
(21, '05', '05', '05', '72238279', 'DF', 'BRASÍLIA', 'SETOR HABITACIONAL PÔR DO SOL (CEILÂNDIA)'),
(22, '05', '05', '05', '72238279', 'DF', 'BRASÍLIA', 'SETOR HABITACIONAL PÔR DO SOL (CEILÂNDIA)'),
(23, '05', '05', '05', '72238279', 'DF', 'BRASÍLIA', 'SETOR HABITACIONAL PÔR DO SOL (CEILÂNDIA)'),
(28, 'shps 502', '05', 'conjun', 'ceilan', '72238279', '05', 'DF'),
(32, 'sphs', '05', '', 'ceilandia', '72238279', 'psul', 'MS'),
(33, 'Quadra SHPS Quadra 502 Conjunto C', '', '', 'Brasília', '72238279', 'Setor Habitacional Pôr do Sol (Ceilândia)', 'DF'),
(34, 'Quadra SHPS Quadra 502 Conjunto C', '05', NULL, 'Brasília', '72238279', 'Setor Habitacional Pôr do Sol (Ceilândia)', 'DF');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_feedback`
--

CREATE TABLE `tb_feedback` (
  `id_Feedback` int(11) NOT NULL,
  `id_Cliente` int(11) DEFAULT NULL,
  `nota` int(11) DEFAULT NULL CHECK (`nota` between 1 and 5),
  `data_feedback` datetime DEFAULT current_timestamp(),
  `comentario` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_fidelidade`
--

CREATE TABLE `tb_fidelidade` (
  `id_Fidelidade` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `descricao` text NOT NULL,
  `pontos_por_real` decimal(5,2) DEFAULT NULL,
  `pontos_por_servico` int(11) DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_funcionario`
--

CREATE TABLE `tb_funcionario` (
  `id_Funcionario` int(11) NOT NULL,
  `id_Endereco` int(11) DEFAULT NULL,
  `nome` varchar(150) NOT NULL,
  `cpf` varchar(14) NOT NULL,
  `telefone` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `dt_admissao` date NOT NULL,
  `salario` decimal(10,2) NOT NULL,
  `cargo` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_funcionario`
--

INSERT INTO `tb_funcionario` VALUES
(1, 11, 'Camila Almeida Santos', '333.444.555-66', '(11) 96666-7777', 'camila.santos@salao.com', '2020-03-15', 4500.00, 'Cabeleireira Senior'),
(2, 12, 'Fernanda Costa Lima', '444.555.666-77', '(11) 95555-6666', 'fernanda.lima@salao.com', '2019-05-22', 3800.00, 'Colorista'),
(3, 1, 'Juliana Oliveira Pereira', '555.666.777-88', '(11) 94444-5555', 'juliana.pereira@salao.com', '2021-01-10', 3200.00, 'Manicure e Pedicure'),
(4, 2, 'Patrícia Rodrigues Gomes', '666.777.888-99', '(11) 93333-4444', 'patricia.gomes@salao.com', '2018-11-05', 4200.00, 'Esteticista'),
(5, 3, 'Aline Martins Castro', '777.888.999-00', '(11) 92222-3333', 'aline.castro@salao.com', '2022-02-18', 3500.00, 'Maquiadora Profissional'),
(6, 4, 'Renata Souza Dias', '888.999.000-11', '(11) 91111-2222', 'renata.dias@salao.com', '2020-07-30', 4000.00, 'Terapeuta Capilar'),
(7, 5, 'Beatriz Ferreira Rocha', '999.000.111-22', '(11) 90000-1111', 'beatriz.rocha@salao.com', '2021-09-12', 3700.00, 'Massoterapeuta'),
(8, 6, 'Mariana Barbosa Teixeira', '000.111.222-33', '(11) 98888-0000', 'mariana.teixeira@salao.com', '2022-04-25', 3000.00, 'Design de Sobrancelhas'),
(9, 7, 'Gabriela Nunes Mendes', '111.222.333-44', '(11) 97777-1111', 'gabriela.mendes@salao.com', '2023-01-08', 2800.00, 'Alongamento de Cílios'),
(10, 8, 'Isabela Cunha Vieira arroz', '222.333.444-55', '(11) 96666-2222', 'isabela.vieira@salao.com', '2019-08-14', 4100.00, 'Gerente de Beleza'),
(15, 1, 'tiago dos santos ', '04189141178', '61984015631', 'tiago@thijess.com', '1993-06-04', 25000.00, 'Cabeleireiro(a)');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_promocoes`
--

CREATE TABLE `tb_promocoes` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `desconto_percentual` decimal(5,2) NOT NULL,
  `data_inicio` date NOT NULL,
  `data_fim` date NOT NULL,
  `ativa` tinyint(1) DEFAULT 1,
  `produto_id` int(11) DEFAULT NULL,
  `categoria_id` int(11) DEFAULT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_atualizacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_promocoes`
--

INSERT INTO `tb_promocoes` VALUES
(1, 'Verão Radiante lindo', 'Promoção especial para tratamentos faciais de verão', 20.00, '2023-11-01', '2023-11-30', 1, NULL, 1, '2025-04-13 20:21:20', '2025-06-24 01:55:48'),
(2, 'Limpeza de Pele Premium', 'Pacote com 3 sessões de limpeza de pele', 25.00, '2023-11-15', '2023-12-15', 1, 5, NULL, '2025-04-13 20:21:20', '2025-04-13 20:21:20'),
(3, 'Hidratação Intensa', 'Hidratação facial + máscara nutritiva', 15.00, '2023-11-01', '2023-11-20', 1, 8, NULL, '2025-04-13 20:21:20', '2025-04-13 20:21:20'),
(4, 'Reconstrução Capilar', 'Reconstrução + hidratação + corte', 30.00, '2023-11-10', '2023-11-30', 1, NULL, 2, '2025-04-13 20:21:20', '2025-04-13 20:21:20'),
(5, 'Escova Progressiva', 'Escova progressiva com produto premium', 15.00, '2023-11-05', '2023-12-05', 1, 12, NULL, '2025-04-13 20:21:20', '2025-04-13 20:21:20'),
(6, 'Pacote Luzes', 'Luzes + corte + hidratação', 20.00, '2023-11-01', '2023-11-25', 0, NULL, 2, '2025-04-13 20:21:20', '2025-04-13 20:21:20'),
(7, 'Pé e Mão na Medida', 'Manicure + pedicure + esmaltação', 10.00, '2023-11-01', '2023-12-31', 1, NULL, 3, '2025-04-13 20:21:20', '2025-04-13 20:21:20'),
(8, 'Alongamento de Unhas', 'Alongamento em gel + manutenção grátis', 18.00, '2023-11-20', '2023-12-10', 1, 15, NULL, '2025-04-13 20:21:20', '2025-04-13 20:21:20'),
(9, 'Spa dos Pés', 'Tratamento completo para os pés', 12.00, '2023-11-15', '2023-11-30', 1, NULL, 3, '2025-04-13 20:21:20', '2025-04-13 20:21:20'),
(10, 'Black Friday Beleza', 'Descontos especiais em todos os serviços', 40.00, '2023-11-24', '2023-11-24', 1, NULL, NULL, '2025-04-13 20:21:20', '2025-04-13 20:21:20'),
(11, 'Natal Glamour', 'Pacote completo de beleza para as festas', 25.00, '2023-12-10', '2023-12-22', 1, NULL, NULL, '2025-04-13 20:21:20', '2025-04-13 20:21:20');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_servico`
--

CREATE TABLE `tb_servico` (
  `id_Servico` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `descricao` text NOT NULL,
  `preco` decimal(10,2) NOT NULL,
  `carga_horaria` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_servico`
--

INSERT INTO `tb_servico` VALUES
(1, 'Corte Feminino Premium', 'Corte personalizado com análise de visagismo e finalização profissional', 120.00, 60),
(2, 'Coloração Global', 'Coloração completa com tonalizante profissional', 180.00, 120),
(3, 'Mechas Californianas', 'Técnica de mechas que clareia gradualmente as pontas', 300.00, 180),
(4, 'Tratamento Capilar VIP', 'Hidratação intensiva com produtos luxo e terapia térmica', 220.00, 90),
(5, 'Manicure Completa', 'Cuticulagem, hidratação, esfoliação e esmaltação gel', 80.00, 60),
(6, 'Pedicure Spa', 'Pedicure com hidromassagem, esfoliação e máscara nutritiva', 100.00, 75),
(7, 'Alongamento de Unhas em Gel', 'Alongamento em gel com manutenção mensal', 150.00, 120),
(8, 'Maquiagem Profissional', 'Maquiagem para eventos com produtos de alta performance', 150.00, 90),
(9, 'Design de Sobrancelhas', 'Design com henna e técnica de preenchimento fio a fio', 60.00, 45),
(10, 'Depilação Completa', 'Depilação com cera quente ou fria em todas as áreas', 200.00, 120),
(11, 'Massagem Relaxante', 'Massagem terapêutica com óleos essenciais (60min)', 160.00, 60),
(12, 'Limpeza de Pele Premium', 'Limpeza profunda com extração, máscara e hidratação', 180.00, 90),
(13, 'Banho de Lua', 'Clareamento íntimo completo com produtos especiais', 120.00, 60),
(14, 'Alongamento de Cílios', 'Fio a fio com volume russo (manutenção a cada 20 dias)', 200.00, 120),
(15, 'Day Spa Completo', 'Pacote com massagem, hidratação e maquiagem (4h)', 450.00, 240),
(20, 'Corte de Cabelo', '', 60.00, 0),
(21, 'Escova', '', 80.00, 0),
(22, 'Manicure', '', 50.00, 0),
(23, 'Pedicure', '', 55.00, 0),
(24, 'Tratamento Capilar', '', 150.00, 0);

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_transacoes`
--

CREATE TABLE `tb_transacoes` (
  `id_Transacoes` int(11) NOT NULL,
  `id_Cliente` int(11) DEFAULT NULL,
  `id_Servico` int(11) DEFAULT NULL,
  `id_Agendamentos` int(11) DEFAULT NULL,
  `data_conclusao` datetime DEFAULT current_timestamp(),
  `valor_final` decimal(10,2) DEFAULT NULL,
  `satisfacao` enum('1','2','3','4','5') DEFAULT NULL,
  `pontos_gerados` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_transacoes`
--

INSERT INTO `tb_transacoes` VALUES
(1, 1, 1, 48, '2025-07-13 00:00:00', 120.00, '5', 10),
(2, 2, 2, 49, '2025-07-14 00:00:00', 80.00, '4', 8),
(3, 3, 3, 50, '2025-07-15 00:00:00', 60.00, '5', 6),
(4, 4, 4, 51, '2025-07-16 00:00:00', 150.00, '5', 12),
(5, 5, 5, 52, '2025-07-17 00:00:00', 200.00, '5', 15),
(6, 1, 1, 53, '2025-07-19 00:00:00', 60.00, '5', 5),
(7, 2, 2, 54, '2025-07-19 00:00:00', 80.00, '4', 8),
(8, 3, 3, 55, '2025-07-19 00:00:00', 50.00, '5', 5),
(9, 4, 4, 56, '2025-07-18 00:00:00', 150.00, '5', 10),
(10, 5, 5, 57, '2025-07-18 00:00:00', 100.00, '5', 10);

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_usuario`
--

CREATE TABLE `tb_usuario` (
  `id_usuario` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `cpf` varchar(14) DEFAULT NULL,
  `data_nascimento` date DEFAULT NULL,
  `genero` enum('masculino','feminino','outro') DEFAULT NULL,
  `telefone` varchar(15) DEFAULT NULL,
  `nivel_acesso` enum('profissional','administrador','cliente') NOT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL,
  `id_endereco` int(11) DEFAULT NULL,
  `data_cadastro` datetime DEFAULT current_timestamp(),
  `ultimo_acesso` datetime DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `notificacoes_email` tinyint(1) DEFAULT 1,
  `lembretes_agendamento` tinyint(1) DEFAULT 1,
  `tema_preferido` enum('claro','escuro','sistema') DEFAULT 'claro'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_usuario`
--

INSERT INTO `tb_usuario` VALUES
(1, 'João Teste', '	joao@email.com', '$2y$10$TmCHQ0fYxJSxq.jdPIPMgeUjqjKIHYXvW3Ur7E3NbUOGnPq6k/SL', '0412391245', '0000-00-00', 'masculino', '61984015631', 'profissional', NULL, NULL, '2025-06-15 11:09:52', NULL, 1, 1, 1, 'claro'),
(3, 'João Teste', 'joao@email.com', '$2y$10$ykRWEfKcU9RbQrwKqCqCneFtpJikDFHzsA0wPrR5hHFhJJEVeGHUu', NULL, NULL, NULL, NULL, '', NULL, NULL, '2025-06-15 11:12:22', NULL, 1, 1, 1, 'claro'),
(4, 'Admin Teste', 'admin@thijess.com', '$2y$10$f7fhrQDIOHU2e5gIoZ.yR.2bH85j/ygN0cAsHtbThmsk..TIOlggC', NULL, '2020-10-05', 'masculino', '61984052365', 'administrador', NULL, 34, '2025-06-19 16:44:29', '2025-07-27 22:45:42', 1, 1, 1, 'claro'),
(5, '496549649', 'dsfgdsgfsd@teste.com', '$2y$10$SFZWg7SilwP2rzacQOvAduU7GuihG3dhmKZiNzT47U5koXwoJScOW', '149.489.489-48', NULL, NULL, NULL, '', NULL, NULL, '2025-07-03 23:24:04', NULL, 1, 1, 1, 'claro'),
(6, 'dsgfdshg', 'teste@thijess.com', '$2y$10$v6QfvxKW3EEy1WvgI9wPLeiP0YRK4sJG/jYS0gvUdA/e4VHOqaMj6', '898.485.465-46', NULL, NULL, NULL, '', NULL, NULL, '2025-07-03 23:28:31', NULL, 1, 1, 1, 'claro'),
(7, 'teste5000', 'teste5000@teste.com', '$2y$10$GVmJE5m.5uutiyVKaH1rieS.GLnankR.00pkPmrkCStIslSejHUtO', '888.888.888-88', NULL, NULL, NULL, '', NULL, NULL, '2025-07-03 23:34:39', NULL, 1, 1, 1, 'claro'),
(8, 'fsgsrg', 'teste300@teste.com', '$2y$10$hzHnrLwc1vAprAqMqzbHde4Y8ehujK3vywjK4LdPOY7xTZo7PhtKa', '999.999.999-99', NULL, NULL, NULL, '', NULL, NULL, '2025-07-03 23:36:16', NULL, 1, 1, 1, 'claro'),
(9, 'TESTE', 'admin@teste.com', '$2y$10$q4tXh5QWa7tvfKL4xY2bsO3oGtqtiqkE.QKHlEM4Sie/3E0GhxeOq', '444.555.588-88', NULL, NULL, NULL, '', NULL, NULL, '2025-07-09 19:47:16', NULL, 1, 1, 1, 'claro');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `tb_agendamentos`
--
ALTER TABLE `tb_agendamentos`
  ADD PRIMARY KEY (`id_Agendamentos`),
  ADD KEY `id_Cliente` (`id_Cliente`),
  ADD KEY `id_Funcionario` (`id_Funcionario`),
  ADD KEY `id_Servico` (`id_Servico`);

--
-- Índices de tabela `tb_chat_mensagens`
--
ALTER TABLE `tb_chat_mensagens`
  ADD PRIMARY KEY (`id_mensagem`),
  ADD KEY `fk_cliente_chat` (`id_cliente`);

--
-- Índices de tabela `tb_cliente`
--
ALTER TABLE `tb_cliente`
  ADD PRIMARY KEY (`id_Cliente`),
  ADD UNIQUE KEY `cpf` (`cpf`),
  ADD KEY `id_Endereco` (`id_Endereco`);

--
-- Índices de tabela `tb_endereco`
--
ALTER TABLE `tb_endereco`
  ADD PRIMARY KEY (`id_Endereco`);

--
-- Índices de tabela `tb_feedback`
--
ALTER TABLE `tb_feedback`
  ADD PRIMARY KEY (`id_Feedback`),
  ADD KEY `id_Cliente` (`id_Cliente`);

--
-- Índices de tabela `tb_fidelidade`
--
ALTER TABLE `tb_fidelidade`
  ADD PRIMARY KEY (`id_Fidelidade`);

--
-- Índices de tabela `tb_funcionario`
--
ALTER TABLE `tb_funcionario`
  ADD PRIMARY KEY (`id_Funcionario`),
  ADD UNIQUE KEY `cpf` (`cpf`),
  ADD KEY `id_Endereco` (`id_Endereco`);

--
-- Índices de tabela `tb_promocoes`
--
ALTER TABLE `tb_promocoes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `tb_servico`
--
ALTER TABLE `tb_servico`
  ADD PRIMARY KEY (`id_Servico`);

--
-- Índices de tabela `tb_transacoes`
--
ALTER TABLE `tb_transacoes`
  ADD PRIMARY KEY (`id_Transacoes`),
  ADD KEY `id_Cliente` (`id_Cliente`),
  ADD KEY `id_Servico` (`id_Servico`),
  ADD KEY `id_Agendamentos` (`id_Agendamentos`);

--
-- Índices de tabela `tb_usuario`
--
ALTER TABLE `tb_usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `cpf` (`cpf`),
  ADD KEY `id_endereco` (`id_endereco`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `tb_agendamentos`
--
ALTER TABLE `tb_agendamentos`
  MODIFY `id_Agendamentos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT de tabela `tb_chat_mensagens`
--
ALTER TABLE `tb_chat_mensagens`
  MODIFY `id_mensagem` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `tb_cliente`
--
ALTER TABLE `tb_cliente`
  MODIFY `id_Cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT de tabela `tb_endereco`
--
ALTER TABLE `tb_endereco`
  MODIFY `id_Endereco` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT de tabela `tb_feedback`
--
ALTER TABLE `tb_feedback`
  MODIFY `id_Feedback` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tb_fidelidade`
--
ALTER TABLE `tb_fidelidade`
  MODIFY `id_Fidelidade` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tb_funcionario`
--
ALTER TABLE `tb_funcionario`
  MODIFY `id_Funcionario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `tb_promocoes`
--
ALTER TABLE `tb_promocoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `tb_servico`
--
ALTER TABLE `tb_servico`
  MODIFY `id_Servico` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de tabela `tb_transacoes`
--
ALTER TABLE `tb_transacoes`
  MODIFY `id_Transacoes` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `tb_usuario`
--
ALTER TABLE `tb_usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `tb_agendamentos`
--
ALTER TABLE `tb_agendamentos`
  ADD CONSTRAINT `tb_agendamentos_ibfk_1` FOREIGN KEY (`id_Cliente`) REFERENCES `tb_cliente` (`id_Cliente`),
  ADD CONSTRAINT `tb_agendamentos_ibfk_2` FOREIGN KEY (`id_Funcionario`) REFERENCES `tb_funcionario` (`id_Funcionario`),
  ADD CONSTRAINT `tb_agendamentos_ibfk_3` FOREIGN KEY (`id_Servico`) REFERENCES `tb_servico` (`id_Servico`);

--
-- Restrições para tabelas `tb_chat_mensagens`
--
ALTER TABLE `tb_chat_mensagens`
  ADD CONSTRAINT `fk_cliente_chat` FOREIGN KEY (`id_cliente`) REFERENCES `tb_cliente` (`id_Cliente`) ON DELETE SET NULL;

--
-- Restrições para tabelas `tb_cliente`
--
ALTER TABLE `tb_cliente`
  ADD CONSTRAINT `tb_cliente_ibfk_1` FOREIGN KEY (`id_Endereco`) REFERENCES `tb_endereco` (`id_Endereco`);

--
-- Restrições para tabelas `tb_feedback`
--
ALTER TABLE `tb_feedback`
  ADD CONSTRAINT `tb_feedback_ibfk_1` FOREIGN KEY (`id_Cliente`) REFERENCES `tb_cliente` (`id_Cliente`);

--
-- Restrições para tabelas `tb_funcionario`
--
ALTER TABLE `tb_funcionario`
  ADD CONSTRAINT `tb_funcionario_ibfk_1` FOREIGN KEY (`id_Endereco`) REFERENCES `tb_endereco` (`id_Endereco`);

--
-- Restrições para tabelas `tb_transacoes`
--
ALTER TABLE `tb_transacoes`
  ADD CONSTRAINT `tb_transacoes_ibfk_1` FOREIGN KEY (`id_Cliente`) REFERENCES `tb_cliente` (`id_Cliente`),
  ADD CONSTRAINT `tb_transacoes_ibfk_2` FOREIGN KEY (`id_Servico`) REFERENCES `tb_servico` (`id_Servico`),
  ADD CONSTRAINT `tb_transacoes_ibfk_3` FOREIGN KEY (`id_Agendamentos`) REFERENCES `tb_agendamentos` (`id_Agendamentos`);

--
-- Restrições para tabelas `tb_usuario`
--
ALTER TABLE `tb_usuario`
  ADD CONSTRAINT `tb_usuario_ibfk_1` FOREIGN KEY (`id_endereco`) REFERENCES `tb_endereco` (`id_Endereco`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
