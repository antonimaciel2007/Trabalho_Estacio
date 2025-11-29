-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 29/11/2025 às 18:25
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `noir`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `categoria` varchar(50) NOT NULL,
  `marca` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(10,2) DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `products`
--

INSERT INTO `products` (`id`, `nome`, `categoria`, `marca`, `descricao`, `preco`, `imagem`) VALUES
(1, 'Perfume Yves Saint Laurent Libre', 'feminino', 'Yves Saint Laurent', 'Eau de Parfum 30ml', 482.90, 'imagens/ysl.jpg'),
(2, 'Yves Saint Laurent Y edp', 'masculino', 'Yves Saint Laurent', 'Eau de Parfum, 100ml', 745.90, 'imagens/ysl_2.jpg'),
(3, 'Dior Sauvage edt', 'masculino', 'Dior', 'Eau de Toilette, 200ml', 1189.90, 'imagens/dior.jpg'),
(4, 'Yves Saint Laurent Myself', 'masculino', 'Yves Saint Laurent', 'Parfum, 150ml', 949.90, 'imagens/myself.jpg'),
(5, 'Yves Saint Laurent Mon Paris', 'feminino', 'Yves Saint Laurent', 'Eau de Parfum', 1099.90, 'imagens/monparis.jpg'),
(6, 'Dior Miss Dior Rose', 'feminino', 'Dior', 'Eau de Toilette, 100ml', 915.90, 'imagens/missdior.jpg'),
(7, 'Dior Homme Intense', 'masculino', 'Dior', 'Eau de Parfum, 100ml', 899.90, 'imagens/diorhome.jpg'),
(8, 'Dior J\'adore', 'feminino', 'Dior', 'Eau de Parfum, 30ml', 615.90, 'imagens/jadore.jpg'),
(9, 'Jean Paul Gaultier Le Male Le Parfum', 'masculino', 'Jean Paul Gaultier', 'Eau de Parfum, 125ml', 615.90, 'imagens/leparfum.jpg'),
(10, 'Jean Paul Gaultier Scandal Absolu', 'masculino', 'Jean Paul Gaultier', 'Elixir, 150ml', 1099.90, 'imagens/scandal2.jpg'),
(11, 'Jean Paul Gaultier Divine', 'feminino', 'Jean Paul Gaultier', 'Parfum, 100ml', 699.90, 'imagens/divine1.jpg'),
(12, 'Jean Paul Gaultier Scandal Le Parfum', 'feminino', 'Jean Paul Gaultier', 'Parfum, 80ml', 720.90, 'imagens/scandalfeminino.jpg');

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `email` varchar(200) NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `nome`, `email`, `senha_hash`, `criado_em`) VALUES
(1, 'antoni', 'antoni.abreu07@gmail.com', '$2y$10$3lZDX8C.PdrFZtWRKvYCaerTZ5ZAlJFslwNO3VzYuVARdyqY4V7cS', '2025-11-29 15:58:30'),
(2, 'antoni', 'antoni.abreu@icloud.com', '$2y$10$p1aUsAScbQCRSM/2cTTBxO4WJmzq7TPHHsrMQRooZY/d135AUK5YO', '2025-11-29 16:30:57');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
