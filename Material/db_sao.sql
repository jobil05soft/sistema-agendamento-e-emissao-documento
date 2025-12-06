-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 16-Maio-2025 às 15:18
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `db_sao`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_agendamento`
--

CREATE TABLE `tb_agendamento` (
  `id_agendamento` int(10) UNSIGNED NOT NULL,
  `status` varchar(50) DEFAULT NULL,
  `codigo` varchar(50) DEFAULT NULL,
  `tb_horarios_id` int(11) NOT NULL,
  `tb_servicos_id_servico` int(11) NOT NULL,
  `tb_pessoa_id_pessoa` int(11) NOT NULL,
  `updated_at` datetime DEFAULT current_timestamp(),
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_cliente`
--

CREATE TABLE `tb_cliente` (
  `id_cliente` int(11) NOT NULL,
  `tb_pessoa_id` int(11) NOT NULL,
  `create_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_emissao`
--

CREATE TABLE `tb_emissao` (
  `id_emissao` int(11) NOT NULL,
  `tb_servicos_id_servico` int(11) NOT NULL,
  `tb_cliente_id_cliente` int(11) NOT NULL,
  `codigo` varchar(45) DEFAULT NULL,
  `numero_certificado` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `rup` varchar(50) DEFAULT NULL,
  `rup_exit` datetime DEFAULT NULL,
  `rup_comprovativo` varchar(250) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_horarios`
--

CREATE TABLE `tb_horarios` (
  `id_hora` int(11) NOT NULL,
  `data` date DEFAULT NULL,
  `hora` time DEFAULT NULL,
  `capacidade` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_pessoa`
--

CREATE TABLE `tb_pessoa` (
  `id_pessoa` int(11) NOT NULL,
  `nome` varchar(250) DEFAULT NULL,
  `sobrenome` varchar(45) DEFAULT NULL,
  `bilhete` varchar(14) DEFAULT NULL,
  `data_emissao_bilhete` datetime DEFAULT current_timestamp(),
  `nome_pai` varchar(250) DEFAULT NULL,
  `nome_mae` varchar(250) DEFAULT NULL,
  `data_nasc` date DEFAULT NULL,
  `estado_civil` varchar(40) DEFAULT NULL,
  `provincia` varchar(60) DEFAULT NULL,
  `municipio` varchar(40) DEFAULT NULL,
  `comuna` varchar(40) DEFAULT NULL,
  `foto` varchar(250) DEFAULT NULL,
  `anexo` varchar(250) DEFAULT NULL,
  `tipo_user` enum('admin','cliente') DEFAULT NULL,
  `senha` varchar(250) DEFAULT NULL,
  `email` varchar(250) DEFAULT NULL,
  `ativo` enum('0','1') DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_servicos`
--

CREATE TABLE `tb_servicos` (
  `id_servico` int(11) NOT NULL,
  `designacao` varchar(250) NOT NULL DEFAULT '0',
  `fins` varchar(100) DEFAULT NULL,
  `preco` decimal(6,2) DEFAULT NULL,
  `status_agendado` enum('sim','nao') DEFAULT 'nao',
  `status_emissao` enum('sim','nao') NOT NULL DEFAULT 'nao',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_telefone`
--

CREATE TABLE `tb_telefone` (
  `id` int(11) NOT NULL,
  `numero` varchar(20) DEFAULT NULL,
  `ativo` char(2) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `tb_pessoa_id_pessoa` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `tb_agendamento`
--
ALTER TABLE `tb_agendamento`
  ADD PRIMARY KEY (`id_agendamento`),
  ADD KEY `fk_tb_agendamento_tb_horarios1_idx` (`tb_horarios_id`),
  ADD KEY `fk_tb_agendamento_tb_servicos1_idx` (`tb_servicos_id_servico`),
  ADD KEY `fk_tb_agendamento_tb_pessoa1_idx` (`tb_pessoa_id_pessoa`);

--
-- Índices para tabela `tb_cliente`
--
ALTER TABLE `tb_cliente`
  ADD PRIMARY KEY (`id_cliente`),
  ADD KEY `fk_tb_cliente_tb_pessoa1_idx` (`tb_pessoa_id`);

--
-- Índices para tabela `tb_emissao`
--
ALTER TABLE `tb_emissao`
  ADD PRIMARY KEY (`id_emissao`),
  ADD KEY `tb_servicos_id_servico` (`tb_servicos_id_servico`),
  ADD KEY `tb_cliente_id_cliente` (`tb_cliente_id_cliente`);

--
-- Índices para tabela `tb_horarios`
--
ALTER TABLE `tb_horarios`
  ADD PRIMARY KEY (`id_hora`);

--
-- Índices para tabela `tb_pessoa`
--
ALTER TABLE `tb_pessoa`
  ADD PRIMARY KEY (`id_pessoa`);

--
-- Índices para tabela `tb_servicos`
--
ALTER TABLE `tb_servicos`
  ADD PRIMARY KEY (`id_servico`);

--
-- Índices para tabela `tb_telefone`
--
ALTER TABLE `tb_telefone`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tb_telefone_tb_pessoa1_idx` (`tb_pessoa_id_pessoa`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `tb_agendamento`
--
ALTER TABLE `tb_agendamento`
  MODIFY `id_agendamento` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tb_cliente`
--
ALTER TABLE `tb_cliente`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tb_emissao`
--
ALTER TABLE `tb_emissao`
  MODIFY `id_emissao` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tb_horarios`
--
ALTER TABLE `tb_horarios`
  MODIFY `id_hora` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tb_pessoa`
--
ALTER TABLE `tb_pessoa`
  MODIFY `id_pessoa` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tb_servicos`
--
ALTER TABLE `tb_servicos`
  MODIFY `id_servico` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tb_telefone`
--
ALTER TABLE `tb_telefone`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `tb_agendamento`
--
ALTER TABLE `tb_agendamento`
  ADD CONSTRAINT `fk_tb_agendamento_tb_horarios1` FOREIGN KEY (`tb_horarios_id`) REFERENCES `tb_horarios` (`id_hora`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_tb_agendamento_tb_pessoa1` FOREIGN KEY (`tb_pessoa_id_pessoa`) REFERENCES `tb_pessoa` (`id_pessoa`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_tb_agendamento_tb_servicos1` FOREIGN KEY (`tb_servicos_id_servico`) REFERENCES `tb_servicos` (`id_servico`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Limitadores para a tabela `tb_cliente`
--
ALTER TABLE `tb_cliente`
  ADD CONSTRAINT `fk_tb_cliente_tb_pessoa1` FOREIGN KEY (`tb_pessoa_id`) REFERENCES `tb_pessoa` (`id_pessoa`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Limitadores para a tabela `tb_emissao`
--
ALTER TABLE `tb_emissao`
  ADD CONSTRAINT `fk_tb_cliente_has_tb_servicos_tb_servicos1` FOREIGN KEY (`tb_servicos_id_servico`) REFERENCES `tb_servicos` (`id_servico`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_tb_emissao_tb_cliente1` FOREIGN KEY (`tb_cliente_id_cliente`) REFERENCES `tb_cliente` (`id_cliente`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Limitadores para a tabela `tb_telefone`
--
ALTER TABLE `tb_telefone`
  ADD CONSTRAINT `fk_tb_telefone_tb_pessoa1` FOREIGN KEY (`tb_pessoa_id_pessoa`) REFERENCES `tb_pessoa` (`id_pessoa`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
