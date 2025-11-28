-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 26-Nov-2025 às 20:13
-- Versão do servidor: 10.4.24-MariaDB
-- versão do PHP: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `fabricadepicole`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `fechamentos`
--

CREATE TABLE `fechamentos` (
  `id` int(11) NOT NULL,
  `data_referencia` date NOT NULL,
  `total_faturado` decimal(10,2) DEFAULT NULL,
  `qtd_pedidos` int(11) DEFAULT NULL,
  `sabor_mais_vendido` varchar(100) DEFAULT NULL,
  `data_geracao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `fechamentos`
--

INSERT INTO `fechamentos` (`id`, `data_referencia`, `total_faturado`, `qtd_pedidos`, `sabor_mais_vendido`, `data_geracao`) VALUES
(1, '2025-11-26', '200000.00', 1, 'chocolate', '2025-11-26 14:26:39');

-- --------------------------------------------------------

--
-- Estrutura da tabela `ingredientes`
--

CREATE TABLE `ingredientes` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `categoria` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `ingredientes`
--

INSERT INTO `ingredientes` (`id`, `nome`, `categoria`) VALUES
(1, 'leite em pó ,mercado ramos', 'Conservante'),
(2, 'leite em pó ', 'Aditivo Nutritivo'),
(3, 'leite em pó ', 'Conservante');

-- --------------------------------------------------------

--
-- Estrutura da tabela `producao`
--

CREATE TABLE `producao` (
  `id` int(11) NOT NULL,
  `id_sabor` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `data_producao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `producao`
--

INSERT INTO `producao` (`id`, `id_sabor`, `quantidade`, `data_producao`) VALUES
(1, 1, 300, '2025-11-26 14:00:08'),
(2, 2, 500, '2025-11-26 14:11:44'),
(3, 3, 300, '2025-11-26 14:26:23'),
(4, 4, 200, '2025-11-26 14:56:43');

-- --------------------------------------------------------

--
-- Estrutura da tabela `revendedores`
--

CREATE TABLE `revendedores` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `cnpj` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `revendedores`
--

INSERT INTO `revendedores` (`id`, `nome`, `cnpj`) VALUES
(1, 'leite em pó ', '56578879076'),
(2, 'leite', '56578879076'),
(3, 'picole de creme', '60239234022');

-- --------------------------------------------------------

--
-- Estrutura da tabela `sabores`
--

CREATE TABLE `sabores` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `tipo` varchar(50) DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL,
  `ingredientes_desc` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `sabores`
--

INSERT INTO `sabores` (`id`, `nome`, `tipo`, `preco`, `ingredientes_desc`) VALUES
(1, 'chocolate', 'Ao Leite', '200.00', 'chocolate ao leite'),
(2, 'chocolate', 'Ao Leite', '20.00', 'chocolate ao leite'),
(3, 'morango', 'À Base de Água', '150.00', 'abase da agua'),
(4, 'creme', 'Ao Leite', '25.00', 'leite');

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `username`, `password`) VALUES
(1, 'admin', '1234');

-- --------------------------------------------------------

--
-- Estrutura da tabela `vendas`
--

CREATE TABLE `vendas` (
  `id` int(11) NOT NULL,
  `id_revendedor` int(11) NOT NULL,
  `id_sabor` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `data_venda` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `vendas`
--

INSERT INTO `vendas` (`id`, `id_revendedor`, `id_sabor`, `quantidade`, `valor_total`, `data_venda`) VALUES
(1, 1, 1, 1000, '200000.00', '2025-11-26 14:12:53'),
(2, 2, 2, 100, '2000.00', '2025-11-26 14:34:22'),
(3, 2, 2, 100, '2000.00', '2025-11-26 14:46:51'),
(4, 3, 4, 200, '5000.00', '2025-11-26 14:59:56');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `fechamentos`
--
ALTER TABLE `fechamentos`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `ingredientes`
--
ALTER TABLE `ingredientes`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `producao`
--
ALTER TABLE `producao`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_sabor` (`id_sabor`);

--
-- Índices para tabela `revendedores`
--
ALTER TABLE `revendedores`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `sabores`
--
ALTER TABLE `sabores`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `vendas`
--
ALTER TABLE `vendas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_sabor` (`id_sabor`),
  ADD KEY `fk_venda_revendedor` (`id_revendedor`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `fechamentos`
--
ALTER TABLE `fechamentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `ingredientes`
--
ALTER TABLE `ingredientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `producao`
--
ALTER TABLE `producao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `revendedores`
--
ALTER TABLE `revendedores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `sabores`
--
ALTER TABLE `sabores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `vendas`
--
ALTER TABLE `vendas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `producao`
--
ALTER TABLE `producao`
  ADD CONSTRAINT `producao_ibfk_1` FOREIGN KEY (`id_sabor`) REFERENCES `sabores` (`id`);

--
-- Limitadores para a tabela `vendas`
--
ALTER TABLE `vendas`
  ADD CONSTRAINT `fk_venda_revendedor` FOREIGN KEY (`id_revendedor`) REFERENCES `revendedores` (`id`),
  ADD CONSTRAINT `vendas_ibfk_1` FOREIGN KEY (`id_revendedor`) REFERENCES `revendedores` (`id`),
  ADD CONSTRAINT `vendas_ibfk_2` FOREIGN KEY (`id_sabor`) REFERENCES `sabores` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
