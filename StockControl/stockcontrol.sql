-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 14/10/2025 às 03:47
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
-- Banco de dados: `stockcontrol`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `comentarios`
--

CREATE TABLE `comentarios` (
  `id_comentario` int(11) NOT NULL,
  `id_produto` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `comentario` text NOT NULL,
  `data_hora` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `comentarios`
--

INSERT INTO `comentarios` (`id_comentario`, `id_produto`, `id_usuario`, `comentario`, `data_hora`) VALUES
(5, 1, 1, 'Amei esse vestido! Super leve e confortável.', '2025-10-13 22:28:29'),
(6, 1, 3, 'Lindo demais, só poderia ter mais opções de cor.', '2025-10-13 22:28:29'),
(7, 2, 2, 'Blusa elegante e com ótimo caimento.', '2025-10-13 22:28:29'),
(8, 2, 4, 'Ficou um pouco apertada, mas o tecido é ótimo.', '2025-10-13 22:28:29'),
(9, 3, 1, 'Jeans de boa qualidade, veste muito bem.', '2025-10-13 22:28:29'),
(10, 3, 5, 'Gostei da modelagem, mas achei a cor um pouco escura.', '2025-10-13 22:28:29'),
(11, 4, 2, 'Linda saia! O plissado dá um charme.', '2025-10-13 22:28:29'),
(12, 4, 6, 'A saia é linda, mas ficou um pouco longa para mim.', '2025-10-13 22:28:29'),
(13, 5, 1, 'Jaqueta perfeita para dias frescos.', '2025-10-13 22:28:29'),
(14, 5, 3, 'Adorei! Muito estilosa e confortável.', '2025-10-13 22:28:29'),
(15, 6, 2, 'Macacão estiloso, ficou ótimo no corpo.', '2025-10-13 22:28:29'),
(16, 6, 4, 'Tecido maravilhoso! Recomendo.', '2025-10-13 22:28:29'),
(17, 7, 1, 'Blazer de qualidade, ideal para o trabalho.', '2025-10-13 22:28:29'),
(18, 7, 5, 'Uso para entrevistas, passa muita confiança.', '2025-10-13 22:28:29');

-- --------------------------------------------------------

--
-- Estrutura para tabela `movimentacoes`
--

CREATE TABLE `movimentacoes` (
  `id_movimentacao` int(11) NOT NULL,
  `id_produto` int(11) NOT NULL,
  `acao` varchar(50) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `data_hora` timestamp NOT NULL DEFAULT current_timestamp(),
  `detalhes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `movimentacoes`
--

INSERT INTO `movimentacoes` (`id_movimentacao`, `id_produto`, `acao`, `usuario_id`, `data_hora`, `detalhes`) VALUES
(7, 1, 'entrada', 2, '2025-10-14 01:28:29', 'Adição inicial de estoque - 15 unidades'),
(8, 2, 'entrada', 2, '2025-10-14 01:28:29', 'Adição inicial de estoque - 25 unidades'),
(9, 3, 'entrada', 2, '2025-10-14 01:28:29', 'Adição inicial de estoque - 20 unidades'),
(10, 4, 'entrada', 2, '2025-10-14 01:28:29', 'Adição inicial de estoque - 10 unidades'),
(11, 5, 'entrada', 2, '2025-10-14 01:28:29', 'Adição inicial de estoque - 8 unidades'),
(12, 6, 'entrada', 2, '2025-10-14 01:28:29', 'Adição inicial de estoque - 12 unidades'),
(13, 7, 'entrada', 2, '2025-10-14 01:28:29', 'Adição inicial de estoque - 6 unidades'),
(14, 7, 'Editado', 2, '2025-10-14 01:29:13', 'Quantidade: 6 -> 0'),
(15, 7, 'Editado', 2, '2025-10-14 01:31:01', 'Imagem atualizada'),
(16, 7, 'Editado', 2, '2025-10-14 01:33:11', 'Imagem atualizada'),
(17, 7, 'Editado', 2, '2025-10-14 01:34:07', 'Quantidade: 0 -> 2'),
(18, 6, 'Editado', 2, '2025-10-14 01:36:32', 'Imagem atualizada'),
(19, 5, 'Editado', 2, '2025-10-14 01:37:35', 'Imagem atualizada'),
(20, 4, 'Editado', 2, '2025-10-14 01:38:37', 'Imagem atualizada'),
(21, 3, 'Editado', 2, '2025-10-14 01:40:07', 'Imagem atualizada'),
(22, 2, 'Editado', 2, '2025-10-14 01:43:20', 'Imagem atualizada'),
(23, 1, 'Editado', 2, '2025-10-14 01:44:03', 'Imagem atualizada'),
(24, 5, 'Editado', 2, '2025-10-14 01:44:12', 'Quantidade: 8 -> 1'),
(25, 2, 'Editado', 2, '2025-10-14 01:44:26', 'Quantidade: 25 -> 0');

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos`
--

CREATE TABLE `produtos` (
  `id_produto` int(11) NOT NULL,
  `nome_produto` varchar(100) NOT NULL,
  `descricao` text NOT NULL,
  `quantidade` int(11) NOT NULL,
  `preco` decimal(10,2) NOT NULL,
  `imagem` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `produtos`
--

INSERT INTO `produtos` (`id_produto`, `nome_produto`, `descricao`, `quantidade`, `preco`, `imagem`) VALUES
(1, 'Vestido Floral Curto', 'Vestido leve com estampa floral, ideal para o verão.', 15, 129.90, '68edaae3d70ba.png'),
(2, 'Blusa de Seda', 'Blusa feminina de seda com toque macio e acabamento delicado.', 0, 89.99, '68edaab8630ef.png'),
(3, 'Calça Jeans Skinny', 'Calça jeans azul escura, modelagem justa para o dia a dia.', 20, 149.90, '68eda9f7998d6.png'),
(4, 'Saia Plissada Midi', 'Saia midi com plissado fino e cintura alta.', 10, 109.50, '68eda99dddc7a.png'),
(5, 'Jaqueta Jeans Oversized', 'Jaqueta jeans com modelagem oversized e lavagem clara.', 1, 199.00, '68eda95fd9b39.png'),
(6, 'Macacão Pantacourt', 'Macacão estilo pantacourt com tecido leve e alças finas.', 12, 139.90, '68eda9201f990.png'),
(7, 'Blazer Feminino Alfaiataria', 'Blazer com corte reto e forro interno.', 2, 229.90, '68eda8570ffd7.png');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nome_usuario` text NOT NULL,
  `email_usuario` text NOT NULL,
  `senha_usuario` text NOT NULL,
  `tipo_usuario` enum('cliente','admin') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nome_usuario`, `email_usuario`, `senha_usuario`, `tipo_usuario`) VALUES
(1, 'amanda', 'amanda@amanda.com', '$2y$10$T92ABXXj3p1VxdsaMgYpUefLzcEBgSpIlfHF.huhchB5T7sBLhLS6', 'cliente'),
(2, 'julia', 'julia@gmail.com', '$2y$10$H4bA1UytxEvuDtcXEfofku6VflcznUIO137PqT4WW1Ca5i64BvT5O', 'admin'),
(3, 'carla', 'carla@email.com', '$2y$10$zq8NQpQnKjUQjIjh93sJeOtXYfAmhNgIw7pI/xe0WeYDQb.D64YvK', 'cliente'),
(4, 'fernanda', 'fernanda@email.com', '$2y$10$LMNOpAxGbqP6bF9PbZ1OyOdtkbl92py7mDZqXeMNLKcYqVm9KjNyK', 'cliente'),
(5, 'marina', 'marina@email.com', '$2y$10$WjRzFk5U4EfHJzN2lP34aeTy1KQylCSWc/PM8EMNtkYxojO2zK.xO', 'cliente'),
(6, 'raquel', 'raquel@email.com', '$2y$10$8rFDy7ZlwV59N8BbD/F3jOdkPtkC4K2ZflgS9h0W8A4I/UxRkMQTy', 'cliente');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id_comentario`),
  ADD KEY `id_produto` (`id_produto`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Índices de tabela `movimentacoes`
--
ALTER TABLE `movimentacoes`
  ADD PRIMARY KEY (`id_movimentacao`),
  ADD KEY `id_produto` (`id_produto`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id_produto`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id_comentario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de tabela `movimentacoes`
--
ALTER TABLE `movimentacoes`
  MODIFY `id_movimentacao` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id_produto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `comentarios`
--
ALTER TABLE `comentarios`
  ADD CONSTRAINT `comentarios_ibfk_1` FOREIGN KEY (`id_produto`) REFERENCES `produtos` (`id_produto`) ON DELETE CASCADE,
  ADD CONSTRAINT `comentarios_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Restrições para tabelas `movimentacoes`
--
ALTER TABLE `movimentacoes`
  ADD CONSTRAINT `movimentacoes_ibfk_1` FOREIGN KEY (`id_produto`) REFERENCES `produtos` (`id_produto`),
  ADD CONSTRAINT `movimentacoes_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id_usuario`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
