-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 20-Jan-2026 às 17:22
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `blog_culinaria`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nome` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `categorias`
--

INSERT INTO `categorias` (`id`, `nome`) VALUES
(1, 'Doces'),
(2, 'Salgados'),
(3, 'Vegano'),
(4, 'Rápido'),
(5, 'Tradicional');

-- --------------------------------------------------------

--
-- Estrutura da tabela `comentarios`
--

CREATE TABLE `comentarios` (
  `id` int(11) NOT NULL,
  `receita_id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `texto` text NOT NULL,
  `data_criacao` datetime DEFAULT current_timestamp(),
  `usuario_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `comentarios`
--

INSERT INTO `comentarios` (`id`, `receita_id`, `nome`, `texto`, `data_criacao`, `usuario_id`) VALUES
(1, 1, 'maria dos anjos', 'vou testar com certeza!!', '2026-01-12 11:28:04', NULL),
(2, 1, '', 'aahayy', '2026-01-12 11:55:15', 2),
(3, 1, '', 'gostei', '2026-01-12 14:55:55', 3),
(5, 5, '', 'primeiro a comentar', '2026-01-19 15:10:24', 3),
(6, 4, '', 'teste', '2026-01-19 15:10:47', 3);

-- --------------------------------------------------------

--
-- Estrutura da tabela `favoritos`
--

CREATE TABLE `favoritos` (
  `usuario_id` int(11) NOT NULL,
  `receita_id` int(11) NOT NULL,
  `data_add` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `favoritos`
--

INSERT INTO `favoritos` (`usuario_id`, `receita_id`, `data_add`) VALUES
(1, 1, '2026-01-16 16:13:23'),
(1, 4, '2026-01-16 15:54:16'),
(1, 19, '2026-01-20 16:07:58'),
(3, 1, '2026-01-12 14:55:08'),
(3, 4, '2026-01-20 11:21:52');

-- --------------------------------------------------------

--
-- Estrutura da tabela `historico_posts`
--

CREATE TABLE `historico_posts` (
  `id` int(11) NOT NULL,
  `receita_id` int(11) NOT NULL,
  `titulo` varchar(255) DEFAULT NULL,
  `ingredientes` text DEFAULT NULL,
  `preparo` text DEFAULT NULL,
  `data_alteracao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `historico_posts`
--

INSERT INTO `historico_posts` (`id`, `receita_id`, `titulo`, `ingredientes`, `preparo`, `data_alteracao`) VALUES
(1, 4, 'bolo de chocolate', '2 Chávenas de farinha com fermento;\r\n1 Chávena de chocolate em pó; (Conselho: Saquetas Pantagruel)\r\n1 Chávena de açúcar amarelo; (Opção: Açúcar Branco)\r\n1/2 Chávena de óleo; (Opção: Margarina)\r\n1 Chávena de água morna;\r\n2 Ovos Classe L/XL;\r\n1 Colher de sopa de fermento em pó.\r\nApesar de opcional, aconselho fazerem uma cobertura para o nosso bolinho. Vai precisar de:\r\n3 Colheres de sopa de chocolate em pó (Conselho: Saquetas Pantagruel);\r\n1 Colher de sopa de margarina ou manteiga;\r\n4 Colheres de sopa de leite;\r\n1 Lata de leite condensado (Opção: Normal, ou Magro).', 'Pré aqueça o forno a 180º. Numa taça à escolha, misture os ingredientes secos, ou seja, a farinha, o chocolate em pó e o açúcar, à exceção do fermento. Misture todos muito bem.\r\nAdicione lentamente o óleo, envolvendo os ingredientes secos. Adicione a água, os ovos e misture novamente.\r\n\r\nO segredo para a massa deste nosso bolo ficar mais fofinha é o tempo que demora a bater a massa, este nunca deve ser inferior a 4 minutos. Vamos exercitar esses braços!\r\nAcrescente o fermento em pó e bata a massa durante mais 30 segundos.\r\nAgora, vamos verter o preparado para uma forma untada com manteiga e polvilhada com farinha, ou forrada com papel vegetal.\r\nVamos levar ao forno, durante 40 a 50 minutos. Enquanto coze, iniciamos a nossa cobertura. Numa panela, em lume brando, coloque o chocolate em pó com a margarina e o leite. Mexa sempre, para a boa integração dos ingredientes.\r\n\r\nQuando o preparado estiver quase a levantar fervura, juntamos o leite condensado e mexemos bem, até obtermos uma mistura cremosa.\r\nAtenção, não queremos um ponto brigadeiro, por isso retirem antes que engrosse demasiado.\r\nCom o bolo fora do forno, aguardamos que se encontre semi-arrefecido, para vertermos a cobertura ainda quente.\r\n\r\nDeste modo, vai poder penetrar ligeiramente na massa e tornar o nosso bolo mais húmido.\r\nTerminado! Para finalizar, pode usar raspas de chocolate branco, frutos secos, ou morangos.', '2026-01-12 15:22:48'),
(2, 4, 'bolo de choc', '2 Chávenas de farinha com fermento;\r\n1 Chávena de chocolate em pó; (Conselho: Saquetas Pantagruel)\r\n1 Chávena de açúcar amarelo; (Opção: Açúcar Branco)\r\n1/2 Chávena de óleo; (Opção: Margarina)\r\n1 Chávena de água morna;\r\n2 Ovos Classe L/XL;\r\n1 Colher de sopa de fermento em pó.\r\nApesar de opcional, aconselho fazerem uma cobertura para o nosso bolinho. Vai precisar de:\r\n3 Colheres de sopa de chocolate em pó (Conselho: Saquetas Pantagruel);\r\n1 Colher de sopa de margarina ou manteiga;\r\n4 Colheres de sopa de leite;\r\n1 Lata de leite condensado (Opção: Normal, ou Magro).', 'Pré aqueça o forno a 180º. Numa taça à escolha, misture os ingredientes secos, ou seja, a farinha, o chocolate em pó e o açúcar, à exceção do fermento. Misture todos muito bem.\r\nAdicione lentamente o óleo, envolvendo os ingredientes secos. Adicione a água, os ovos e misture novamente.\r\n\r\nO segredo para a massa deste nosso bolo ficar mais fofinha é o tempo que demora a bater a massa, este nunca deve ser inferior a 4 minutos. Vamos exercitar esses braços!\r\nAcrescente o fermento em pó e bata a massa durante mais 30 segundos.\r\nAgora, vamos verter o preparado para uma forma untada com manteiga e polvilhada com farinha, ou forrada com papel vegetal.\r\nVamos levar ao forno, durante 40 a 50 minutos. Enquanto coze, iniciamos a nossa cobertura. Numa panela, em lume brando, coloque o chocolate em pó com a margarina e o leite. Mexa sempre, para a boa integração dos ingredientes.\r\n\r\nQuando o preparado estiver quase a levantar fervura, juntamos o leite condensado e mexemos bem, até obtermos uma mistura cremosa.\r\nAtenção, não queremos um ponto brigadeiro, por isso retirem antes que engrosse demasiado.\r\nCom o bolo fora do forno, aguardamos que se encontre semi-arrefecido, para vertermos a cobertura ainda quente.\r\n\r\nDeste modo, vai poder penetrar ligeiramente na massa e tornar o nosso bolo mais húmido.\r\nTerminado! Para finalizar, pode usar raspas de chocolate branco, frutos secos, ou morangos.', '2026-01-16 15:42:07'),
(3, 4, 'bolo de choc', '2 Chávenas de farinha com fermento;\r\n1 Chávena de chocolate em pó; (Conselho: Saquetas Pantagruel)\r\n1 Chávena de açúcar amarelo; (Opção: Açúcar Branco)\r\n1/2 Chávena de óleo; (Opção: Margarina)\r\n1 Chávena de água morna;\r\n2 Ovos Classe L/XL;\r\n1 Colher de sopa de fermento em pó.\r\nApesar de opcional, aconselho fazerem uma cobertura para o nosso bolinho. Vai precisar de:\r\n3 Colheres de sopa de chocolate em pó (Conselho: Saquetas Pantagruel);\r\n1 Colher de sopa de margarina ou manteiga;\r\n4 Colheres de sopa de leite;\r\n1 Lata de leite condensado (Opção: Normal, ou Magro).', 'Pré aqueça o forno a 180º. Numa taça à escolha, misture os ingredientes secos, ou seja, a farinha, o chocolate em pó e o açúcar, à exceção do fermento. Misture todos muito bem.\r\nAdicione lentamente o óleo, envolvendo os ingredientes secos. Adicione a água, os ovos e misture novamente.\r\n\r\nO segredo para a massa deste nosso bolo ficar mais fofinha é o tempo que demora a bater a massa, este nunca deve ser inferior a 4 minutos. Vamos exercitar esses braços!\r\nAcrescente o fermento em pó e bata a massa durante mais 30 segundos.\r\nAgora, vamos verter o preparado para uma forma untada com manteiga e polvilhada com farinha, ou forrada com papel vegetal.\r\nVamos levar ao forno, durante 40 a 50 minutos. Enquanto coze, iniciamos a nossa cobertura. Numa panela, em lume brando, coloque o chocolate em pó com a margarina e o leite. Mexa sempre, para a boa integração dos ingredientes.\r\n\r\nQuando o preparado estiver quase a levantar fervura, juntamos o leite condensado e mexemos bem, até obtermos uma mistura cremosa.\r\nAtenção, não queremos um ponto brigadeiro, por isso retirem antes que engrosse demasiado.\r\nCom o bolo fora do forno, aguardamos que se encontre semi-arrefecido, para vertermos a cobertura ainda quente.\r\n\r\nDeste modo, vai poder penetrar ligeiramente na massa e tornar o nosso bolo mais húmido.\r\nTerminado! Para finalizar, pode usar raspas de chocolate branco, frutos secos, ou morangos.', '2026-01-16 15:53:55'),
(4, 4, 'bolo de choc', '2 Chávenas de farinha com fermento;\r\n1 Chávena de chocolate em pó; (Conselho: Saquetas Pantagruel)\r\n1 Chávena de açúcar amarelo; (Opção: Açúcar Branco)\r\n1/2 Chávena de óleo; (Opção: Margarina)\r\n1 Chávena de água morna;\r\n2 Ovos Classe L/XL;\r\n1 Colher de sopa de fermento em pó.\r\nApesar de opcional, aconselho fazerem uma cobertura para o nosso bolinho. Vai precisar de:\r\n3 Colheres de sopa de chocolate em pó (Conselho: Saquetas Pantagruel);\r\n1 Colher de sopa de margarina ou manteiga;\r\n4 Colheres de sopa de leite;\r\n1 Lata de leite condensado (Opção: Normal, ou Magro).', 'Pré aqueça o forno a 180º. Numa taça à escolha, misture os ingredientes secos, ou seja, a farinha, o chocolate em pó e o açúcar, à exceção do fermento. Misture todos muito bem.\r\nAdicione lentamente o óleo, envolvendo os ingredientes secos. Adicione a água, os ovos e misture novamente.\r\n\r\nO segredo para a massa deste nosso bolo ficar mais fofinha é o tempo que demora a bater a massa, este nunca deve ser inferior a 4 minutos. Vamos exercitar esses braços!\r\nAcrescente o fermento em pó e bata a massa durante mais 30 segundos.\r\nAgora, vamos verter o preparado para uma forma untada com manteiga e polvilhada com farinha, ou forrada com papel vegetal.\r\nVamos levar ao forno, durante 40 a 50 minutos. Enquanto coze, iniciamos a nossa cobertura. Numa panela, em lume brando, coloque o chocolate em pó com a margarina e o leite. Mexa sempre, para a boa integração dos ingredientes.\r\n\r\nQuando o preparado estiver quase a levantar fervura, juntamos o leite condensado e mexemos bem, até obtermos uma mistura cremosa.\r\nAtenção, não queremos um ponto brigadeiro, por isso retirem antes que engrosse demasiado.\r\nCom o bolo fora do forno, aguardamos que se encontre semi-arrefecido, para vertermos a cobertura ainda quente.\r\n\r\nDeste modo, vai poder penetrar ligeiramente na massa e tornar o nosso bolo mais húmido.\r\nTerminado! Para finalizar, pode usar raspas de chocolate branco, frutos secos, ou morangos.', '2026-01-20 11:24:46'),
(5, 15, 'Escondidinho de carne moída', 'Ingredientes (8 porções)\r\nbatata\r\n1 kg de batata\r\ncarne moída\r\n500 g de carne moída\r\nqueijo mussarela\r\n200 g de queijo mussarela\r\nazeite\r\nazeite\r\ncebola\r\n1 cebola\r\nalho\r\n1 dente de alho amassado\r\nsal\r\nsal a gosto\r\npimenta branca\r\npimenta branca a gosto\r\ncheiro-verde\r\ncheiro-verde a gosto\r\nleite\r\n1/2 copo de leite\r\nmanteiga\r\n2 colheres de manteiga', '1\r\nDescasque as batatas, corte ao meio e cozinhe com água e sal.\r\n\r\n2\r\nDepois de cozidas, amasse as batatas, adicione o leite e a manteiga, mexa bem até formar um purê e reserve.\r\n\r\n3\r\nEm uma panela, adicione 1 fio de azeite, a cebola, o alho e refogue a carne moída.\r\n\r\n4\r\nTempere com sal, pimenta branca, cheiro-verde e cozinhe até secar a água que se formar na panela.\r\n\r\n5\r\nForre um refratário com a metade do purê de batatas.\r\n\r\n6\r\nAcrescente uma camada de queijo e uma camada de carne moída.\r\n\r\n7\r\nRepita o processo e finalize com queijo ralado por cima.\r\n\r\n8\r\nLeve ao forno por 40 minutos.', '2026-01-20 14:26:53'),
(6, 19, 'Estrogonofe vegano', 'Ingredientes (4 porções)\r\n1 xícara de aveia\r\n2 xícaras de água morna\r\n1 fio de azeite\r\n1/2 cebola picada\r\n4 dentes de alho picado\r\n300 g de palmito pupunha picado\r\n100 g de cogumelos champignon fatiados\r\n1 xícara de molho de tomate\r\n2 colheres (sopa) de mostarda\r\n1/2 xícara de salsinha\r\ntomilho fresco a gosto\r\nalecrim fresco a gosto\r\n1/2 xícara de água\r\nsal a gosto\r\npimenta-do-reino a gosto', '1\r\nEm uma tigela, misture a aveia com a água morna.\r\n\r\n2\r\nDeixe de molho por 30 minutos.\r\n\r\n3\r\nEm seguida, bata no liquidificador e reserve.\r\n\r\n4\r\nEm uma frigideira, esquente 1 fio de azeite e refogue a cebola e o alho.\r\n\r\n5\r\nAcrescente o palmito, os cogumelos, o molho de tomate, a mostarda e o creme de aveia reservado.\r\n\r\n6\r\nMexa bem e acrescente a salsinha, o tomilho e o alecrim fresco.\r\n\r\n7\r\nAdicione a água e tempere com sal e pimenta-do-reino a gosto.', '2026-01-20 14:36:11'),
(7, 20, 'Mousse de chocolate vegano', 'Ingredientes (3 porções)\r\n1 abacate maduro\r\n2 colheres (sopa) de cacau em pó\r\n1 pitada de canela em pó\r\n4 colheres (sopa) de melado de cana\r\n1 colher (chá) de essência de baunilha', '1\r\nNo liquidificador, adicione o abacate, o cacau, a canela, o melado e a essência de baunilha.\r\n\r\n2\r\nBata bem e leve à geladeira por 2 horas.', '2026-01-20 14:39:21'),
(8, 21, 'Doce de mamão verde com coco prático', 'Ingredientes (25 porções)\r\n2 mamões formosa grandes verdes\r\n1 kg de açúcar\r\n1 litro de água\r\n200 g de coco ralado\r\n15 cravos-da-índia', '1\r\nLave os mamões e corte as suas pontas, descasque-os e retire as sementes.\r\n\r\n2\r\nCorte-os em 4 partes.\r\n\r\n3\r\nUse um ralador grosso para raspar os mamões.\r\n\r\n4\r\nReserve.\r\n\r\n5\r\nColoque numa panela grande o açúcar, a água e os cravos.\r\n\r\n6\r\nLeve ao fogo médio, por aproximadamente 10 minutos, para dissolver e fazer uma calda rala.\r\n\r\n7\r\nAdicione o coco ralado e deixe cozinhar uns 5 minutos.\r\n\r\n8\r\nEm seguida, junte os mamões ralados e mexa.\r\n\r\n9\r\nDeixe cozinhar, mexendo sempre para não pegar no fundo da panela.\r\n\r\n10\r\nO ponto é bem pessoal. Eu prefiro com a calda mais molinha e tem pessoas que preferem mais cremoso, sem calda.\r\n\r\n11\r\nVocê escolhe o seu ponto.\r\n\r\n12\r\nEspere esfriar e guarde na geladeira em potes de vidro, com tampa. Bom apedite.', '2026-01-20 14:52:57'),
(9, 1, 'bacalhau com natas', '140g de Planta Cozinha\r\n4 cebolas\r\n500 g de bacalhau demolhado\r\n1 dente de alho\r\n300 g de batatas\r\nóleo\r\n80 g de farinha\r\n5 dl de leite\r\n2 dl de natas\r\nqueijo ralado', 'Coza o bacalhau e reserve a água da cozedura.\n2. Descasque as cebolas. Corte as cebolas em rodelas.\n3. Num tacho, leve ao lume 60g Planta Cozinha e a cebola em rodelas e deixe refogar até começar a alourar.\n4. Descasque e corte as batatas em cubos e frite-as em óleo quente, sem deixar alourar demasiado.\n5. Escorra o bacalhau, limpe-o de peles e espinhas e faça-o em lascas.\n6. Noutro tacho, derreta agora 80g de Planta Cozinha, junte a farinha e misture bem.\n7. Regue com 5 dl do caldo de cozer o bacalhau e o leite. Deixe cozer cerca de 20 minutos, mexendo de vez em quando.\n8. Junte o bacalhau e as batatas com a cebolada. Junte 2/3 do molho preparado e as natas, misturando bem.\n9. Deite tudo num tabuleiro que possa ir ao forno e à mesa, cubra com o restante molho e polvilhe com queijo ralado. Leve a gratinar em forno quente.\n', '2026-01-20 14:56:11'),
(10, 18, 'Macarrão com molho de tomate, ervilhas e burrata', 'Ingredientes (6 porções)\nAzeite de Oliva Extra Virgem\n1 a 2 cebolas médias picadas\n3 dentes de alho picados\n1 lata de tomate pelado em pedaços (aprox. 400 g)\n225 g de ervilhas\n525 g de macarrão de sua preferência\n3 burratas\nManjericão fresco a gosto\nFlor de sal a gosto\nPimenta-do-reino a gosto', '1\r\nEm uma frigideira grande, aqueça um fio de Azeite de Oliva Extra Virgem Clássico e refogue a cebola e o alho por cerca de 4 minutos, até ficarem macios e levemente dourados.\r\n\r\n2\r\nAdicione o tomate pelado em pedaços, misture bem, tempere com flor de sal e pimenta-do-reino a gosto e deixe cozinhar por aproximadamente 5 minutos, até o molho apurar.\r\n\r\n3\r\nEnquanto isso, cozinhe o macarrão em água abundante com sal, conforme as instruções da embalagem. Reserve um pouco da água do cozimento.\r\n\r\n4\r\nAcrescente as ervilhas ao molho de tomate, misture e deixe cozinhar por 3 minutos\r\n\r\n5\r\nEscorra o macarrão e incorpore ao molho de tomate com ervilhas, ajustando a textura com um pouco da água do cozimento, se necessário.\r\n\r\n6\r\nDistribua a massa nos pratos e coloque por cima a burrata rasgada ou cortada em pedaços.\r\n\r\n7\r\nFinalize com folhas de manjericão fresco, flor de sal, pimenta-do-reino e um fio generoso de Azeite de Oliva Extra Virgem Clássico antes de servir.\r\n\r\n8\r\nSobre o azeite escolhido!\r\nAZEITE GALLO EXTRA VIRGEM CLÁSSICO, é um azeite para todos os dias! O sabor original do azeite Gallo. Uma combinação balanceada de sabores e aromas, com perfil equilibrado de frutado, amargo e picante, e moderadas notas de doce. Ideal para cozinhar e dar um toque adicional de sabor nas finalizações e preparos do dia a dia!', '2026-01-20 15:05:29'),
(11, 18, 'Macarrão com molho de tomate, ervilhas e burrata', 'Ingredientes (6 porções)\r\nAzeite de Oliva Extra Virgem\r\n1 a 2 cebolas médias picadas\r\n3 dentes de alho picados\r\n1 lata de tomate pelado em pedaços (aprox. 400 g)\r\n225 g de ervilhas\r\n525 g de macarrão de sua preferência\r\n3 burratas\r\nManjericão fresco a gosto\r\nFlor de sal a gosto\r\nPimenta-do-reino a gosto', 'Em uma frigideira grande, aqueça um fio de Azeite de Oliva Extra Virgem Clássico e refogue a cebola e o alho por cerca de 4 minutos, até ficarem macios e levemente dourados.\r\nAdicione o tomate pelado em pedaços, misture bem, tempere com flor de sal e pimenta-do-reino a gosto e deixe cozinhar por aproximadamente 5 minutos, até o molho apurar.\r\nEnquanto isso, cozinhe o macarrão em água abundante com sal, conforme as instruções da embalagem. Reserve um pouco da água do cozimento.\r\nAcrescente as ervilhas ao molho de tomate, misture e deixe cozinhar por 3 minutos\r\nEscorra o macarrão e incorpore ao molho de tomate com ervilhas, ajustando a textura com um pouco da água do cozimento, se necessário.\r\nDistribua a massa nos pratos e coloque por cima a burrata rasgada ou cortada em pedaços.\r\nFinalize com folhas de manjericão fresco, flor de sal, pimenta-do-reino e um fio generoso de Azeite de Oliva Extra Virgem Clássico antes de servir.\r\nSobre o azeite escolhido!', '2026-01-20 15:05:55');

-- --------------------------------------------------------

--
-- Estrutura da tabela `receitas`
--

CREATE TABLE `receitas` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descricao` text DEFAULT NULL,
  `ingredientes` text NOT NULL,
  `preparo` text NOT NULL,
  `imagem_url` varchar(255) DEFAULT NULL,
  `data_criacao` datetime DEFAULT current_timestamp(),
  `data_publicacao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `receitas`
--

INSERT INTO `receitas` (`id`, `titulo`, `descricao`, `ingredientes`, `preparo`, `imagem_url`, `data_criacao`, `data_publicacao`) VALUES
(1, 'bacalhau com natas', NULL, '140g de Planta Cozinha\r\n4 cebolas\r\n500 g de bacalhau demolhado\r\n1 dente de alho\r\n300 g de batatas\r\nóleo\r\n80 g de farinha\r\n5 dl de leite\r\n2 dl de natas\r\nqueijo ralado', 'Coza o bacalhau e reserve a água da cozedura.\nDescasque as cebolas. Corte as cebolas em rodelas.\nNum tacho, leve ao lume 60g Planta Cozinha e a cebola em rodelas e deixe refogar até começar a alourar.\nDescasque e corte as batatas em cubos e frite-as em óleo quente, sem deixar alourar demasiado.\nEscorra o bacalhau, limpe-o de peles e espinhas e faça-o em lascas.\nNoutro tacho, derreta agora 80g de Planta Cozinha, junte a farinha e misture bem.\nRegue com 5 dl do caldo de cozer o bacalhau e o leite. Deixe cozer cerca de 20 minutos, mexendo de vez em quando.\nJunte o bacalhau e as batatas com a cebolada. Junte 2/3 do molho preparado e as natas, misturando bem.\nDeite tudo num tabuleiro que possa ir ao forno e à mesa, cubra com o restante molho e polvilhe com queijo ralado. Leve a gratinar em forno quente.\n', 'https://www.planta.pt/-/media/Project/Upfield/Brands/Flora/Flora-Global-PT/Assets/Recipes/Sync-Images/5e07b6cb-c92f-4f6a-871a-7a278eccb365.jpg?rev=9e391ebc91b7494db4d2cc10c4a2eec6&w=1600', '2026-01-12 10:42:58', '2026-01-12 14:46:00'),
(4, 'Bolo de Chocolate', NULL, '2 Chávenas de farinha com fermento;\r\n1 Chávena de chocolate em pó; (Conselho: Saquetas Pantagruel)\r\n1 Chávena de açúcar amarelo; (Opção: Açúcar Branco)\r\n1/2 Chávena de óleo; (Opção: Margarina)\r\n1 Chávena de água morna;\r\n2 Ovos Classe L/XL;\r\n1 Colher de sopa de fermento em pó.\r\nApesar de opcional, aconselho fazerem uma cobertura para o nosso bolinho. Vai precisar de:\r\n3 Colheres de sopa de chocolate em pó (Conselho: Saquetas Pantagruel);\r\n1 Colher de sopa de margarina ou manteiga;\r\n4 Colheres de sopa de leite;\r\n1 Lata de leite condensado (Opção: Normal, ou Magro).', 'Pré aqueça o forno a 180º. Numa taça à escolha, misture os ingredientes secos, ou seja, a farinha, o chocolate em pó e o açúcar, à exceção do fermento. Misture todos muito bem.\r\nAdicione lentamente o óleo, envolvendo os ingredientes secos. Adicione a água, os ovos e misture novamente.\r\n\r\nO segredo para a massa deste nosso bolo ficar mais fofinha é o tempo que demora a bater a massa, este nunca deve ser inferior a 4 minutos. Vamos exercitar esses braços!\r\nAcrescente o fermento em pó e bata a massa durante mais 30 segundos.\r\nAgora, vamos verter o preparado para uma forma untada com manteiga e polvilhada com farinha, ou forrada com papel vegetal.\r\nVamos levar ao forno, durante 40 a 50 minutos. Enquanto coze, iniciamos a nossa cobertura. Numa panela, em lume brando, coloque o chocolate em pó com a margarina e o leite. Mexa sempre, para a boa integração dos ingredientes.\r\n\r\nQuando o preparado estiver quase a levantar fervura, juntamos o leite condensado e mexemos bem, até obtermos uma mistura cremosa.\r\nAtenção, não queremos um ponto brigadeiro, por isso retirem antes que engrosse demasiado.\r\nCom o bolo fora do forno, aguardamos que se encontre semi-arrefecido, para vertermos a cobertura ainda quente.\r\n\r\nDeste modo, vai poder penetrar ligeiramente na massa e tornar o nosso bolo mais húmido.\r\nTerminado! Para finalizar, pode usar raspas de chocolate branco, frutos secos, ou morangos.', 'https://assets.unileversolutions.com/recipes-v2/164246.jpg', '2026-01-12 14:52:12', '2026-01-12 15:05:00'),
(5, 'Torta de Frango', NULL, '\r\n500 g de peito de frango sem pele\r\ncaldo de galinha\r\n1/2 litro de caldo de galinha\r\nóleo\r\n4 colheres (sopa) de óleo\r\nalho\r\n1 dente de alho amassado\r\ncebola\r\n1 cebola picada\r\ntomate\r\n3 tomates sem pele e sem sementes\r\nervilha\r\n1 xícara (chá) de ervilhas\r\nsal\r\nsal a gosto\r\npimenta-do-reino\r\npimenta-do-reino a gosto', 'Modo de preparo : 40min\r\n1\r\nRecheio:\r\nCozinhe o peito de frango no caldo até ficar macio.\r\n\r\n2\r\nSepare 1 xícara (chá) de caldo do cozimento e reserve.\r\n\r\n3\r\nRefogue os demais ingredientes e acrescente as ervilhas por último.\r\n\r\n4\r\nDesfie o frango, misture ao caldo e deixe cozinhar até secar.\r\n\r\n5\r\nMassa:\r\nBata o leite, o óleo e os ovos no liquidificador em velocidade baixa.\r\n\r\n6\r\nAcrescente aos poucos a farinha, o sal e o fermento.\r\n\r\n7\r\nDespeje metade da massa em uma forma untada e adicione o recheio sobre ela.\r\n\r\n8\r\nCubra com o restante de massa e o queijo ralado.\r\n\r\n9\r\nLeve ao forno preaquecido (180° C) até dourar.', 'uploads/696a59329ce78_torta-de-frango-3.jpg', '2026-01-16 15:28:50', '2026-01-16 12:28:50'),
(6, 'Pudim de leite condensado', NULL, 'Ingredientes (8 porções)\r\nPudim\r\nleite condensado\r\n1 lata de leite condensado\r\nleite\r\n1 lata de leite (medida da lata de leite condensado)\r\novo\r\n3 ovos inteiros\r\n\r\nCalda\r\naçúcar\r\n1 xícara (chá) de açúcar\r\nágua\r\n1/2 xícara de água', '1\r\nPudim\r\nPrimeiro, bata bem os ovos no liquidificador.\r\n\r\n2\r\nAcrescente o leite condensado e o leite, e bata novamente.\r\n\r\n3\r\nCalda\r\nDerreta o açúcar na panela até ficar moreno, acrescente a água e deixe engrossar.\r\n\r\n4\r\nColoque em uma forma redonda e despeje a massa do pudim por cima.\r\n\r\n5\r\nAsse em forno médio por 45 minutos, com a assadeira redonda dentro de uma maior com água.\r\n\r\n6\r\nEspete um garfo para ver se está bem assado.\r\n\r\n7\r\nDeixe esfriar e desenforme.', 'uploads/696f8d69e6047_Receita-de-Pudim-Tradicional-Facil-em-Casa.jpg', '2026-01-20 14:12:57', '2026-01-20 14:10:00'),
(7, 'Mousse de limão', NULL, 'Ingredientes (10 porções)\r\nleite condensado\r\n1 lata de leite condensado\r\ncreme de leite\r\n1 lata de creme de leite\r\nsuco de limão\r\n1/2 xícara de suco de limão (esse suco é puro mesmo, sem água, é só espremer o limão)', 'Coloque no liquidificador o creme de leite (com soro mesmo) e o leite condensado.\r\n\r\n2\r\nBata um pouco e depois vá acrescentando o suco do limão, aos poucos.\r\n\r\n3\r\nEle vai ficar bem consistente, leve à geladeira.', 'uploads/696f8e01644b4_maxresdefault.jpg', '2026-01-20 14:15:29', '2026-01-20 14:13:00'),
(8, 'Pavê de morango com chocolate', NULL, 'Ingredientes (1 porção)\r\nbiscoito maisena\r\n1 pacote de bolacha maisena\r\nleite condensado\r\n1 lata de leite condensado\r\ncreme de leite\r\n1 lata de creme de leite\r\nleite\r\n1 lata de leite comum\r\ngema de ovo\r\n2 gemas\r\nfarinha de trigo\r\n1 colher (sopa) de farinha de trigo\r\nmorango\r\n2 xícaras (chá) de morango\r\nbaunilha\r\n1 colher (chá) de baunilha\r\nchocolate meio amargo\r\n100 g de chocolate meio amargo\r\nchantilly\r\n1 xícara (chá) de chantilly\r\nmorango\r\nmorango para decorar\r\nchantilly\r\nchantilly para decorar', '1\r\nNuma panela, coloque o leite condensado, o leite (reserve um pouco), as gemas levemente batidas, a baunilha e a farinha misturada no leite reservado.\r\n\r\n2\r\nMexa até engrossar.\r\n\r\n3\r\nDesligue e junte o creme de leite com o soro.\r\n\r\n4\r\nDivida o creme obtido igualmente em dois refratários.\r\n\r\n5\r\n1° Creme:\r\nNo primeiro refratário, junte o chocolate raspado com o creme ainda quente. Mexa até derreter totalmente. Acrescente 1 xícara (chá) de morango picados. Misture e reserve.\r\n\r\n6\r\n2° Creme:\r\nNo segundo refratário, junte ao creme chantilly e 1 xícara de (chá) de morangos picados. Misture e reserve.\r\n\r\n7\r\nMontagem:\r\nNum refratário, coloque na seguinte ordem: o segundo creme, as bolachas, o creme de chocolate (primeiro creme), bolachas, o segundo creme e o primeiro creme.\r\n\r\n8\r\nPor fim, coloque chantilly no saco de confeitar (bico pitanga médio) e decore. Espalhe sobre o pavê.', 'uploads/696f8e519cb44_3776d8c54f0f90bd6ed9c5414f4e.jpg', '2026-01-20 14:16:49', '2026-01-20 14:16:00'),
(9, 'Suspiro', NULL, '5 claras\r\naçúcar\r\n4 xícaras (chá) de açúcar\r\nlimão\r\n1 limão (aqueles bem verdes e grandes)', '1\r\nFaça a sua neve com as claras de ovos, deixando bem consistente.\r\n\r\n2\r\nNa batedeira, vá acrescentando o açúcar, aos poucos.\r\n\r\n3\r\nColoque em uma refratária de vidro (ou algo assim) e rale um pouco de casquinha de limão só para dar o toquinho final.\r\n\r\n4\r\nLeve ao forno a 100º C.\r\n\r\n5\r\nDeixe por, aproximadamente, 10 minutos e se não crescer, pode aumentar para uns 15 minutos.', 'uploads/696f8eaaf2ccb_a58af42e5365df66bf062ec05f08.jpg', '2026-01-20 14:18:18', '2026-01-20 14:18:00'),
(10, 'Salpicão de frango simples', NULL, '500 g de peito de frango cozido e desfiado\r\n2 cenouras grandes raladas\r\n1 lata de ervilha\r\n1 lata de milho verde\r\n200 g de uva passa\r\n1 maçã\r\nmaionese a gosto\r\ncheiro-verde a gosto\r\nbatata palha a gosto', '1\r\nMisture todos os ingredientes, menos a batata palha.\r\n\r\n2\r\nDepois de tudo misturado, forre com a batata palha.\r\n\r\n3\r\nDepois, e só servir.', 'uploads/696f8f454c1d4_859224e23769dc30e07e4eea4ef9.jpg', '2026-01-20 14:20:53', '2026-01-20 11:20:53'),
(11, 'Salada tropical', NULL, 'alface crespa\r\nalface lisa\r\nrúcula\r\nagrião\r\nendívia\r\n100 g azeitonas verdes\r\n100 g repolho roxo em tiras\r\n1 cenoura ralada em tiras\r\n1 pepino fatiado\r\n100 g queijo parmesão em lascas\r\n100 g tomate seco\r\n12 ovos de codorna\r\n1 vidro palmito\r\n150 g peito de peru fatiado\r\n1 manga fatiada', '1\r\nLave bem as folhagens e cubra o fundo de uma travessa.\r\n\r\n2\r\nCorte o palmito e o peito de peru em rodelas.\r\n\r\n3\r\nAdicione os ingredientes sobre as folhas, deixando o repolho e a cenoura para o final.\r\n\r\n4\r\nSirva com molho de iogurte batido com ervas finas e azeite a gosto.', 'uploads/696f8fbaee8ec_1e353fc3b45e198d9c26cd6af38b.jpg', '2026-01-20 14:22:50', '2026-01-20 14:22:00'),
(12, 'Risoto de camarão', NULL, '400 g de camarão cinza limpo\r\n3 xícaras (chá) de arroz branco\r\n1 cubo de caldo de camarão\r\n1/2 xícara (chá) de pimentão verde cortado em cubos pequenos\r\n1 tomate sem sementes e cortado em cubos pequenos\r\ncheiro-verde picado\r\n2 colheres de extrato de tomate\r\n2 dentes de alho\r\n1 colher (sopa) de azeite\r\nsal\r\n1/2 limão', '1\r\nTempere o camarão com limão e sal, reserve por 10 minutos.\r\n\r\n2\r\nEnquanto isso, faça o arroz, fritando-o muito bem.\r\n\r\n3\r\nEm seguida, coloque água em uma panela, o suficiente para cobrir o arroz (sobrando uns 2 centímetros a mais do que o arroz no fundo da panela).\r\n\r\n4\r\nColoque pouco sal, pois o molho do camarão levará o cubo de caldo de camarão.\r\n\r\n5\r\nCozinhe em fogo baixo até que toda água seque.\r\n\r\n6\r\nRetire do fogo e deixe a tampa da panela aberta (para o arroz não passar do ponto).\r\n\r\n7\r\nE uma frigideira grande, que caiba todo o camarão, doure o alho e coloque todo o camarão sem o suco do limão.\r\n\r\n8\r\nJunte o tomate, o pimentão, o cheiro-verde, o extrato de tomate e o cubo de caldo de camarão.\r\n\r\n9\r\nAdicione um pouco de água, para que tenha molho suficiente para encobrir o camarão na frigideira. Cozinhe em fogo baixo por 5 minutos.\r\n\r\n10\r\nEnquanto isso, retire o arroz e coloque-o em um recipiente de cerâmica ou vidro, solte-o bastante com o garfo.\r\n\r\n11\r\nJunte o molho do camarão e misture, usando em uma das mãos um garfo, e em outra mão uma colher.\r\n\r\n12\r\nDecore com camarões grelhados e coentro, sirva bem quente!', 'uploads/696f900770458_082ad284bc93424c5791349cdb4b.jpg', '2026-01-20 14:24:07', '2026-01-20 14:23:00'),
(13, 'Yakissoba da casa', NULL, 'macarrão espaguete\r\n300 g de espaguete\r\ncebola\r\n1 cebola grande cortada em pedaços médios\r\nóleo\r\n1 colher (sopa) de óleo\r\nbrócolis\r\n1/2 maço pequeno de brócolis\r\ncouve-flor\r\n1/2 maço pequeno de couve-flor\r\nmolho shoyu\r\n10 colheres (sopa) de molho shoyu\r\ncarne\r\n400 g de carne cortada em tiras\r\ncogumelo champignon\r\n100 g de champignon\r\ncenoura\r\n1 cenoura cortada em rodelas\r\nágua\r\n250 ml de água\r\namido de milho\r\n1 colher (sopa) de amido de milho, dissolvido em 50 ml de água\r\nacelga\r\nacelga a gosto', '1\r\nCozinhe o macarrão em ponto al dente e reserve.\r\n\r\n2\r\nEm uma panela, adicione o azeite, a cebola, a carne e refogue bem.\r\n\r\n3\r\nAdicione o molho shoyu e cozinhe por 3 minutos em fogo médio.\r\n\r\n4\r\nAcrescente mais água, aguarde levantar fervura e adicione o amido de milho.\r\n\r\n5\r\nMexa até engrossar, abaixe o fogo e adicione o champignon, a couve-flor, o brócolis e a cenoura.\r\n\r\n6\r\nCozinhe por 8 minutos e acrescente, por último, a acelga e o macarrão.\r\n\r\n7\r\nMisture bem, acerte o sal e tampe a panela por mais 1 minuto.\r\n\r\n8\r\nEstá pronto para servir!', 'uploads/696f9039e22f6_69a959b9d32180b11fd952ec5519.jpg', '2026-01-20 14:24:57', '2026-01-20 14:24:00'),
(14, 'Frango ao creme de milho', NULL, 'Ingredientes (10 porções)\r\nPara o frango\r\npeito de frango\r\n1 peito de frango cozido e desfiado\r\nazeite\r\nazeite a gosto\r\ncebola\r\n1/2 cebola picada\r\nalho\r\n2 dentes de alho amassados\r\nsal\r\nsal\r\nrequeijão\r\n1/2 pote de requeijão\r\npimenta-do-reino\r\npimenta-do-reino a gosto\r\nPara o creme\r\nmilho\r\n1 lata de milho verde escorrida\r\nleite\r\n1 lata de leite\r\namido de milho\r\n1 colher de sopa de amido de milho\r\ncaldo de galinha\r\n1 tablete de caldo de galinha\r\nalho\r\n2 dentes de alho amassados\r\ncebola\r\n1/2 cebola picada\r\nazeite\r\nazeite quanto baste\r\nqueijo ralado\r\nqueijo ralado para polvilhar', '1\r\nFrango:\r\nEm uma panela refogue no azeite, a cebola e o alho.\r\n\r\n2\r\nAdicione o frango e tempere a gosto.\r\n\r\n3\r\nIncorpore o requeijão.\r\n\r\n4\r\nCreme:\r\nBata o milho, o leite, o amido de milho e o caldo de galinha no liquidificador.\r\n\r\n5\r\nEm uma panela refogue a cebola e o alho no azeite.\r\n\r\n6\r\nIncorpore a mistura do liquidificador, mexendo até borbulhar.\r\n\r\n7\r\nMontagem:\r\nDisponha o frango no refratário, por cima o creme de milho.\r\n\r\n8\r\nCubra com queijo ralado e leve ao forno alto por cerca de 30 minutos, ou até dourar.', 'uploads/696f907b746f2_3dc6353c0a6abc1769229421fdc0.jpg', '2026-01-20 14:26:03', '2026-01-20 14:25:00'),
(15, 'Escondidinho de carne moída', NULL, 'Ingredientes (8 porções)\r\nbatata\r\n1 kg de batata\r\ncarne moída\r\n500 g de carne moída\r\nqueijo mussarela\r\n200 g de queijo mussarela\r\nazeite\r\nazeite\r\ncebola\r\n1 cebola\r\nalho\r\n1 dente de alho amassado\r\nsal\r\nsal a gosto\r\npimenta branca\r\npimenta branca a gosto\r\ncheiro-verde\r\ncheiro-verde a gosto\r\nleite\r\n1/2 copo de leite\r\nmanteiga\r\n2 colheres de manteiga', '1\r\nDescasque as batatas, corte ao meio e cozinhe com água e sal.\r\n\r\n2\r\nDepois de cozidas, amasse as batatas, adicione o leite e a manteiga, mexa bem até formar um purê e reserve.\r\n\r\n3\r\nEm uma panela, adicione 1 fio de azeite, a cebola, o alho e refogue a carne moída.\r\n\r\n4\r\nTempere com sal, pimenta branca, cheiro-verde e cozinhe até secar a água que se formar na panela.\r\n\r\n5\r\nForre um refratário com a metade do purê de batatas.\r\n\r\n6\r\nAcrescente uma camada de queijo e uma camada de carne moída.\r\n\r\n7\r\nRepita o processo e finalize com queijo ralado por cima.\r\n\r\n8\r\nLeve ao forno por 40 minutos.', 'uploads/696f90ad7dbb3_645d249ca6da97711639ab593dd4.jpg', '2026-01-20 14:26:41', '2026-01-20 14:26:00'),
(16, 'Bolo de laranja', NULL, 'Ingredientes (12 porções)\r\n4 ovos\r\n2 xícaras (chá) de açúcar\r\n1 xícara (chá) de óleo\r\nsuco de 2 laranjas\r\ncasca de 1 laranja\r\n2 xícaras (chá) de farinha de trigo\r\n1 colher (sopa) de fermento', 'Bata no liquidificador os ovos, o açúcar, o óleo, o suco e a casca da laranja.\nPasse para uma tigela e acrescente a farinha de trigo e o fermento.\nLeve para assar em uma forma com furo central, untada e enfarinhada, por mais ou menos 30 minutos.\nDesenforme o bolo e molhe com suco de laranja.', 'uploads/696f911ad2bfd_12da7842a03c4e0a96c97f6fb5fb.png', '2026-01-20 14:28:42', '2026-01-20 14:28:00'),
(17, 'Macarrão à carbonara', NULL, 'bacon picado a gosto\r\nqueijo ralado a gosto\r\n3 ovos\r\nsal\r\npimenta-do-reino a gosto\r\nmacarrão de sua escolha (espaguete, fusili,etc.)', '1\r\nFrite bem o bacon, até ficar crocante (pode-se adicionar salame picado).\r\n\r\n2\r\nColoque o macarrão para cozinhar em água e sal.\r\n\r\n3\r\nNo refratário onde será servido o macarrão, bata bem os ovos com um garfo.\r\n\r\n4\r\nTempere com sal e pimenta a gosto, e junte o queijo ralado, também a gosto.\r\n\r\n5\r\nQuando o macarrão estiver pronto, escorra e coloque (bem quente) sobre a mistura de ovos, misture bem.\r\n\r\n6\r\nO calor da massa cozinha os ovos.\r\n\r\n7\r\nColoque o bacon, ainda quente, sobre o macarrão e sirva.', 'uploads/696f9173b5bf9_fd42180cc8e319553efbbf01fae2.jpg', '2026-01-20 14:30:11', '2026-01-20 14:29:00'),
(18, 'Macarrão com molho de tomate, ervilhas e burrata', NULL, 'Ingredientes (6 porções)\r\nAzeite de Oliva Extra Virgem\r\n1 a 2 cebolas médias picadas\r\n3 dentes de alho picados\r\n1 lata de tomate pelado em pedaços (aprox. 400 g)\r\n225 g de ervilhas\r\n525 g de macarrão de sua preferência\r\n3 burratas\r\nManjericão fresco a gosto\r\nFlor de sal a gosto\r\nPimenta-do-reino a gosto', 'Em uma frigideira grande, aqueça um fio de Azeite de Oliva Extra Virgem Clássico e refogue a cebola e o alho por cerca de 4 minutos, até ficarem macios e levemente dourados.\r\nAdicione o tomate pelado em pedaços, misture bem, tempere com flor de sal e pimenta-do-reino a gosto e deixe cozinhar por aproximadamente 5 minutos, até o molho apurar.\r\nEnquanto isso, cozinhe o macarrão em água abundante com sal, conforme as instruções da embalagem. Reserve um pouco da água do cozimento.\r\nAcrescente as ervilhas ao molho de tomate, misture e deixe cozinhar por 3 minutos\r\nEscorra o macarrão e incorpore ao molho de tomate com ervilhas, ajustando a textura com um pouco da água do cozimento, se necessário.\r\nDistribua a massa nos pratos e coloque por cima a burrata rasgada ou cortada em pedaços.\r\nFinalize com folhas de manjericão fresco, flor de sal, pimenta-do-reino e um fio generoso de Azeite de Oliva Extra Virgem Clássico antes de servir.', 'uploads/696f92330f57e_be416f4a5fae6f05e2741cad1549.png', '2026-01-20 14:33:23', '2026-01-20 14:31:00'),
(19, 'Estrogonofe vegano', NULL, 'Ingredientes (4 porções)\r\n1 xícara de aveia\r\n2 xícaras de água morna\r\n1 fio de azeite\r\n1/2 cebola picada\r\n4 dentes de alho picado\r\n300 g de palmito pupunha picado\r\n100 g de cogumelos champignon fatiados\r\n1 xícara de molho de tomate\r\n2 colheres (sopa) de mostarda\r\n1/2 xícara de salsinha\r\ntomilho fresco a gosto\r\nalecrim fresco a gosto\r\n1/2 xícara de água\r\nsal a gosto\r\npimenta-do-reino a gosto', '1\r\nEm uma tigela, misture a aveia com a água morna.\r\n\r\n2\r\nDeixe de molho por 30 minutos.\r\n\r\n3\r\nEm seguida, bata no liquidificador e reserve.\r\n\r\n4\r\nEm uma frigideira, esquente 1 fio de azeite e refogue a cebola e o alho.\r\n\r\n5\r\nAcrescente o palmito, os cogumelos, o molho de tomate, a mostarda e o creme de aveia reservado.\r\n\r\n6\r\nMexa bem e acrescente a salsinha, o tomilho e o alecrim fresco.\r\n\r\n7\r\nAdicione a água e tempere com sal e pimenta-do-reino a gosto.', 'uploads/696f92dbe6c74_a68820a0b4255d8dbf76786fd39d.jpg', '2026-01-20 14:35:37', '2026-01-20 14:35:00'),
(20, 'Mousse de chocolate vegano', NULL, 'Ingredientes (3 porções)\r\n1 abacate maduro\r\n2 colheres (sopa) de cacau em pó\r\n1 pitada de canela em pó\r\n4 colheres (sopa) de melado de cana\r\n1 colher (chá) de essência de baunilha', '1\r\nNo liquidificador, adicione o abacate, o cacau, a canela, o melado e a essência de baunilha.\r\n\r\n2\r\nBata bem e leve à geladeira por 2 horas.', 'uploads/696f93994d222_f07e745129f91de9a6cd6b948015.jpg', '2026-01-20 14:39:05', '2026-01-20 11:39:00'),
(21, 'Doce de mamão verde com coco prático', NULL, 'Ingredientes (25 porções)\r\n2 mamões formosa grandes verdes\r\n1 kg de açúcar\r\n1 litro de água\r\n200 g de coco ralado\r\n15 cravos-da-índia', 'Lave os mamões e corte as suas pontas, descasque-os e retire as sementes.\r\nCorte-os em 4 partes.\r\nUse um ralador grosso para raspar os mamões.\r\nReserve.\r\nColoque numa panela grande o açúcar, a água e os cravos.\r\nLeve ao fogo médio, por aproximadamente 10 minutos, para dissolver e fazer uma calda rala.\r\nAdicione o coco ralado e deixe cozinhar uns 5 minutos.\r\nEm seguida, junte os mamões ralados e mexa.\r\nDeixe cozinhar, mexendo sempre para não pegar no fundo da panela.\r\nO ponto é bem pessoal. Eu prefiro com a calda mais molinha e tem pessoas que preferem mais cremoso, sem calda.\r\nVocê escolhe o seu ponto.\r\nEspere esfriar e guarde na geladeira em potes de vidro, com tampa. Bom apedite.', 'uploads/696f93d8a23c9_404cf7d9afa8c1ee0ac9834e56ce.png', '2026-01-20 14:40:24', '2026-01-20 14:39:00');

-- --------------------------------------------------------

--
-- Estrutura da tabela `receita_categorias`
--

CREATE TABLE `receita_categorias` (
  `receita_id` int(11) NOT NULL,
  `categoria_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `receita_categorias`
--

INSERT INTO `receita_categorias` (`receita_id`, `categoria_id`) VALUES
(1, 2),
(4, 1),
(5, 2),
(6, 1),
(7, 1),
(7, 4),
(8, 1),
(9, 1),
(10, 2),
(10, 4),
(11, 4),
(12, 2),
(12, 5),
(13, 2),
(13, 5),
(14, 2),
(14, 5),
(15, 2),
(16, 1),
(16, 5),
(17, 5),
(18, 5),
(19, 3),
(20, 1),
(20, 3),
(21, 1),
(21, 3);

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `papel` enum('admin','user','mod') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `papel`) VALUES
(1, 'administrador', 'chef@admin.com', '$2y$10$kiqACdDpMIVlFMTPRwkVjeKj2D6WPzfqsEKL1Ezx1p0XH1JfMraOu', 'admin'),
(2, 'usuario comum', 'adm@adm.com', '$2y$10$T6J4/QS9Y3ifxdnx0mtTAeknWKAowZPaQNu7VAqtE0F1Ah2BQATBu', 'user'),
(3, 'moderador', 'a@a', '$2y$10$V5naPdF4uN3wGdhkBiRgj.ohRh5Qtsobma9c/g32eh1RksQGMnQ9a', 'mod');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `receita_id` (`receita_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices para tabela `favoritos`
--
ALTER TABLE `favoritos`
  ADD PRIMARY KEY (`usuario_id`,`receita_id`),
  ADD KEY `receita_id` (`receita_id`);

--
-- Índices para tabela `historico_posts`
--
ALTER TABLE `historico_posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `receita_id` (`receita_id`);

--
-- Índices para tabela `receitas`
--
ALTER TABLE `receitas`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `receita_categorias`
--
ALTER TABLE `receita_categorias`
  ADD PRIMARY KEY (`receita_id`,`categoria_id`),
  ADD KEY `categoria_id` (`categoria_id`);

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
-- AUTO_INCREMENT de tabela `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `historico_posts`
--
ALTER TABLE `historico_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `receitas`
--
ALTER TABLE `receitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `comentarios`
--
ALTER TABLE `comentarios`
  ADD CONSTRAINT `comentarios_ibfk_1` FOREIGN KEY (`receita_id`) REFERENCES `receitas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comentarios_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `favoritos`
--
ALTER TABLE `favoritos`
  ADD CONSTRAINT `favoritos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favoritos_ibfk_2` FOREIGN KEY (`receita_id`) REFERENCES `receitas` (`id`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `historico_posts`
--
ALTER TABLE `historico_posts`
  ADD CONSTRAINT `historico_posts_ibfk_1` FOREIGN KEY (`receita_id`) REFERENCES `receitas` (`id`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `receita_categorias`
--
ALTER TABLE `receita_categorias`
  ADD CONSTRAINT `receita_categorias_ibfk_1` FOREIGN KEY (`receita_id`) REFERENCES `receitas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `receita_categorias_ibfk_2` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
