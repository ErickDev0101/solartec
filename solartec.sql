-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 04-Mar-2026 às 20:47
-- Versão do servidor: 10.4.27-MariaDB
-- versão do PHP: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `solartec`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `cep` varchar(10) NOT NULL,
  `rua` varchar(150) DEFAULT NULL,
  `bairro` varchar(100) DEFAULT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `estado` varchar(2) DEFAULT NULL,
  `muito_quente` tinyint(1) DEFAULT NULL,
  `muita_poeira` tinyint(1) DEFAULT NULL,
  `tipo_instalacao` enum('economica','premium') DEFAULT NULL,
  `consumo_mensal` decimal(10,2) DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `tarifa` decimal(10,2) DEFAULT NULL,
  `area_disponivel` decimal(10,2) DEFAULT NULL,
  `orientacao` varchar(20) DEFAULT NULL,
  `consumo` int(11) DEFAULT NULL,
  `tarifa_aplicada` decimal(10,2) DEFAULT NULL,
  `ambiente_quente` varchar(3) DEFAULT NULL,
  `poeira_sujeira` varchar(3) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `clientes`
--

INSERT INTO `clientes` (`id`, `usuario_id`, `cep`, `rua`, `bairro`, `cidade`, `estado`, `muito_quente`, `muita_poeira`, `tipo_instalacao`, `consumo_mensal`, `criado_em`, `tarifa`, `area_disponivel`, `orientacao`, `consumo`, `tarifa_aplicada`, `ambiente_quente`, `poeira_sujeira`) VALUES
(1, 1, ' 54811-512', 'Rua José Ermírio de Morais', 'Alto da Maternidade', 'Moreno', 'PE', 1, 1, 'economica', '300.00', '2026-03-02 19:17:33', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 1, ' 54811-512', 'Rua José Ermírio de Morais', 'Alto da Maternidade', 'Moreno', 'PE', 1, 1, 'economica', '300.00', '2026-03-02 19:33:55', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(3, 1, ' 54811-512', 'Rua José Ermírio de Morais', 'Alto da Maternidade', 'Moreno', 'PE', 1, 1, 'economica', '299.99', '2026-03-02 19:36:10', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(4, 1, ' 54811-512', 'Rua José Ermírio de Morais', 'Alto da Maternidade', 'Moreno', 'PE', 1, 1, 'economica', '500.00', '2026-03-03 17:42:01', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 1, ' 54811-512', 'Rua José Ermírio de Morais', 'Alto da Maternidade', 'Moreno', 'PE', 1, 1, 'economica', '500.00', '2026-03-03 17:48:27', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(6, 1, ' 54811-512', 'Rua José Ermírio de Morais', 'Alto da Maternidade', 'Moreno', 'PE', 1, 1, 'economica', '500.00', '2026-03-03 17:48:44', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(7, 1, ' 54811-512', 'Rua José Ermírio de Morais', 'Alto da Maternidade', 'Moreno', 'PE', 1, 1, 'economica', '500.00', '2026-03-03 17:49:17', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(8, 1, ' 54811-512', 'Rua José Ermírio de Morais', 'Alto da Maternidade', 'Moreno', 'PE', 1, 1, 'economica', '500.00', '2026-03-03 17:50:42', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(9, 1, '54836-033', 'Rua Amaro Crispim da Silva', NULL, NULL, 'PE', NULL, NULL, NULL, '300.00', '2026-03-04 17:26:44', NULL, '0.00', 'norte', NULL, '0.82', NULL, NULL),
(10, 1, '54836-033', 'Rua Amaro Crispim da Silva', NULL, NULL, 'PE', NULL, NULL, NULL, '456.66', '2026-03-04 17:40:29', NULL, '0.00', 'norte', NULL, '0.82', NULL, NULL),
(11, 1, '54836-033', 'Rua Amaro Crispim da Silva', '', '', '', NULL, NULL, NULL, '0.00', '2026-03-04 17:48:23', NULL, '0.00', 'norte', NULL, '0.00', '', ''),
(12, 1, '54836-033', 'Rua Amaro Crispim da Silva', 'Cidade de Deus (Bonança)', 'Moreno', 'PE', NULL, NULL, NULL, '385.90', '2026-03-04 17:53:11', NULL, '0.00', 'norte', NULL, '0.82', NULL, NULL),
(13, 1, '54836-033', NULL, NULL, 'Moreno', 'PE', NULL, NULL, 'economica', '385.90', '2026-03-04 17:56:39', NULL, NULL, NULL, NULL, '0.82', NULL, NULL),
(14, 1, '54836-033', NULL, NULL, 'Moreno', 'PE', NULL, NULL, 'economica', '385.90', '2026-03-04 18:27:07', NULL, NULL, NULL, NULL, '0.82', NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `trabalhe_conosco`
--

CREATE TABLE `trabalhe_conosco` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `cep` varchar(10) NOT NULL,
  `cidade_estado` varchar(100) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `especialidade` varchar(100) DEFAULT NULL,
  `experiencia` text DEFAULT NULL,
  `curriculo_path` varchar(255) DEFAULT NULL,
  `aprovado` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome_completo` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `data_nascimento` date NOT NULL,
  `senha` varchar(255) NOT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  `nivel` enum('cliente','admin') DEFAULT 'cliente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome_completo`, `email`, `data_nascimento`, `senha`, `data_cadastro`, `nivel`) VALUES
(1, 'Thiago Erick Lauriano C. gomes', 'thiago@gmail.com', '2003-07-19', '$2y$10$Ddknifm1EWLz5HjeUTF6k.g.sm5qweUvwjU6k27G2fX0tkYM6keg6', '2026-03-02 19:08:19', 'admin'),
(2, 'caua sostenes francico silva', 'cauasostenesfrancisco@gmail.com', '2006-04-29', '$2y$10$EEkipRia1dT1tXluksdAIuosn/UAtTAR8uBYHhM5b3mGXwBG.rYEu', '2026-03-04 18:43:13', 'cliente');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices para tabela `trabalhe_conosco`
--
ALTER TABLE `trabalhe_conosco`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `trabalhe_conosco`
--
ALTER TABLE `trabalhe_conosco`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `clientes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
