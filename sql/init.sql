-- MySQL dump 10.13  Distrib 8.0.43, for Linux (x86_64)
--
-- Host: localhost    Database: nutri_mais
-- ------------------------------------------------------
-- Server version	8.0.43-0ubuntu0.22.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `about`
--

DROP TABLE IF EXISTS `about`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `about` (
  `id` int NOT NULL AUTO_INCREMENT,
  `content` text COLLATE utf8mb4_general_ci,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `about`
--

LOCK TABLES `about` WRITE;
/*!40000 ALTER TABLE `about` DISABLE KEYS */;
INSERT INTO `about` VALUES (8,'<p data-start=\"235\" data-end=\"541\">Cuidar da sa&uacute;de das pessoas exige tempo, dedica&ccedil;&atilde;o e organiza&ccedil;&atilde;o &mdash; e &eacute; por isso que o&nbsp;<strong data-start=\"321\" data-end=\"331\">Nutri+</strong> existe.<br data-start=\"339\" data-end=\"342\">Criado especialmente para nutricionistas, o Nutri+ &eacute; um sistema completo que <strong data-start=\"419\" data-end=\"461\">simplifica a gest&atilde;o do seu consult&oacute;rio</strong>, permitindo que voc&ecirc; se concentre no que realmente importa: <strong data-start=\"522\" data-end=\"540\">seus pacientes</strong>.</p>\r\n<p data-start=\"543\" data-end=\"731\">Com o Nutri+, voc&ecirc; tem tudo em um s&oacute; lugar:<br data-start=\"586\" data-end=\"589\">📋 <strong data-start=\"592\" data-end=\"629\">Planos alimentares personalizados</strong>,<br data-start=\"630\" data-end=\"633\">📅 <strong data-start=\"636\" data-end=\"658\">Agenda inteligente</strong>,<br data-start=\"659\" data-end=\"662\">📊 <strong data-start=\"665\" data-end=\"691\">Relat&oacute;rios de evolu&ccedil;&atilde;o</strong>,<br data-start=\"692\" data-end=\"695\" data-is-only-node=\"\"><br></p>\r\n<p data-start=\"733\" data-end=\"952\">Nosso objetivo &eacute; facilitar a rotina de quem cuida.<br data-start=\"783\" data-end=\"786\">De profissionais aut&ocirc;nomos a grandes cl&iacute;nicas, o Nutri+ foi feito para <strong data-start=\"857\" data-end=\"909\">tornar o atendimento mais &aacute;gil, moderno e humano</strong> &mdash; com tecnologia que trabalha a seu favor.</p>\r\n<p data-start=\"954\" data-end=\"1024\">💚 <strong data-start=\"957\" data-end=\"1024\">Nutri+ &mdash; mais tempo para cuidar, mais resultados para alcan&ccedil;ar.</strong></p>','upload/1760796306_Apresentação Nutricionista Ilustrado Verde.png');
/*!40000 ALTER TABLE `about` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `faq`
--

DROP TABLE IF EXISTS `faq`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `faq` (
  `id` int NOT NULL AUTO_INCREMENT,
  `question` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `answer` text COLLATE utf8mb4_general_ci,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faq`
--

LOCK TABLES `faq` WRITE;
/*!40000 ALTER TABLE `faq` DISABLE KEYS */;
INSERT INTO `faq` VALUES (1,'💬 O que é o Nutri+?','<p data-start=\"256\" data-end=\"459\">O <strong data-start=\"258\" data-end=\"268\">Nutri+</strong> &eacute; um sistema completo de gest&atilde;o para nutricionistas e cl&iacute;nicas. Ele re&uacute;ne ferramentas para atendimento, planos alimentares, controle financeiro e acompanhamento dos pacientes em um s&oacute; lugar.</p>',NULL),(2,'🧾 Preciso instalar algo no meu computador?','<p>N&atilde;o! O Nutri+ &eacute; <strong data-start=\"536\" data-end=\"551\">100% online</strong>. Voc&ecirc; acessa pelo navegador ou pelo app, de qualquer dispositivo com internet &mdash; computador, tablet ou celular.</p>',NULL),(3,'🗓️ Posso testar antes de assinar?','<p>Sim 😊! Oferecemos um <strong data-start=\"736\" data-end=\"765\">per&iacute;odo de teste gratuito</strong>, para que voc&ecirc; conhe&ccedil;a todas as funcionalidades e veja como o Nutri+ pode facilitar sua rotina.</p>',NULL),(4,'👩‍⚕️ O Nutri+ serve apenas para nutricionistas?','<p>O foco principal &eacute; o nutricionista, mas o sistema tamb&eacute;m pode ser usado por <strong data-start=\"1003\" data-end=\"1034\">cl&iacute;nicas multidisciplinares</strong>, com perfis para outros profissionais da sa&uacute;de.</p>',NULL),(5,'☁️ Meus dados e dos meus pacientes estão seguros?','<p>Com certeza! Utilizamos <strong data-start=\"1173\" data-end=\"1218\">criptografia e backup autom&aacute;tico em nuvem</strong>, garantindo total seguran&ccedil;a e privacidade das suas informa&ccedil;&otilde;es.</p>',NULL),(6,'💳 Quais são as formas de pagamento?','<p>Aceitamos <strong data-start=\"1346\" data-end=\"1381\">cart&atilde;o de cr&eacute;dito, Pix e boleto</strong>. O pagamento &eacute; feito de forma segura e voc&ecirc; pode cancelar a qualquer momento, sem burocracia.</p>',NULL),(7,'📱 O paciente também precisa pagar para usar o app?','<p>N&atilde;o. O <strong data-start=\"1551\" data-end=\"1581\">app do paciente &eacute; gratuito</strong>, e ele pode acessar os planos alimentares, lembretes e acompanhar o progresso sem custo algum.</p>',NULL),(9,'🔄 Posso migrar meus dados de outro sistema?','<p>Sim! Nossa equipe de suporte ajuda voc&ecirc; a <strong data-start=\"1780\" data-end=\"1828\">importar seus pacientes, planos e hist&oacute;ricos</strong> de forma r&aacute;pida e segura.</p>',NULL);
/*!40000 ALTER TABLE `faq` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `features`
--

DROP TABLE IF EXISTS `features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `features` (
  `id` int NOT NULL AUTO_INCREMENT,
  `icon` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `title` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `features`
--

LOCK TABLES `features` WRITE;
/*!40000 ALTER TABLE `features` DISABLE KEYS */;
INSERT INTO `features` VALUES (1,'fa-heart','Planos Alimentares Personalizados','<p>Monte dietas sob medida em poucos minutos. Crie, edite e salve planos com base nas prefer&ecirc;ncias e necessidades de cada paciente.</p>',NULL),(2,'fa-calendar-check','Agenda Inteligente','<p>Organize suas consultas de forma pr&aacute;tica e automatize lembretes para voc&ecirc; e seus pacientes. Nunca mais perca um hor&aacute;rio!</p>',NULL),(3,'fa-mobile-alt','App do Paciente','<p>Permita que seus pacientes acessem seus planos alimentares, acompanhem metas e recebam notifica&ccedil;&otilde;es direto no celular.</p>',NULL),(4,'fa-chart-line','Relatórios de Evolução','<p>Acompanhe o progresso de cada paciente com gr&aacute;ficos e indicadores claros. Veja resultados e motiva&ccedil;&otilde;es em um s&oacute; painel.</p>',NULL),(5,'fa-wallet','Gestão Financeira Simplificada','<p data-start=\"1055\" data-end=\"1161\">Controle recebimentos, gastos e relat&oacute;rios de lucro. Tenha o controle total da sua cl&iacute;nica em suas m&atilde;os.</p>',NULL),(6,'fa-file-alt','Anamnese Digital','<p data-start=\"1210\" data-end=\"1305\">Colete informa&ccedil;&otilde;es detalhadas com formul&aacute;rios personalizados e elimine o papel da sua rotina.</p>',NULL),(7,'fa-link','Integrações Inteligentes','<p>Conecte o Nutri+ com aplicativos de treino, balan&ccedil;as inteligentes e Google Agenda para uma experi&ecirc;ncia completa.</p>\r\n<p>&nbsp;</p>',NULL),(8,'fa-cloud','Tudo na Nuvem','<p data-start=\"1515\" data-end=\"1622\">Acesse seus dados com seguran&ccedil;a de qualquer lugar, a qualquer hora. Seus atendimentos sempre dispon&iacute;veis.</p>',NULL),(9,'fa-comments','Suporte Humanizado','<p data-start=\"1673\" data-end=\"1768\">Conte com uma equipe pronta para te ajudar em cada etapa. R&aacute;pido, atencioso e direto no chat.</p>',NULL);
/*!40000 ALTER TABLE `features` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hero`
--

DROP TABLE IF EXISTS `hero`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hero` (
  `id` int NOT NULL AUTO_INCREMENT,
  `headline` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `subtitle` text COLLATE utf8mb4_general_ci,
  `cta_text` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cta_link` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hero`
--

LOCK TABLES `hero` WRITE;
/*!40000 ALTER TABLE `hero` DISABLE KEYS */;
INSERT INTO `hero` VALUES (3,'Gerenciador para Nutricionistas','<p>Melhore a gest&atilde;o do seu espa&ccedil;o com o <strong>Nutri+</strong></p>','Entre em contato!','https://www.google.com','upload/1760796889_Apresentação Nutricionista Ilustrado Verde.png');
/*!40000 ALTER TABLE `hero` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pricing`
--

DROP TABLE IF EXISTS `pricing`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pricing` (
  `id` int NOT NULL AUTO_INCREMENT,
  `icon` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `plan_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `benefits` text COLLATE utf8mb4_general_ci,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pricing`
--

LOCK TABLES `pricing` WRITE;
/*!40000 ALTER TABLE `pricing` DISABLE KEYS */;
INSERT INTO `pricing` VALUES (4,'fa-leaf','Plano Essencial',39.99,'<p data-start=\"308\" data-end=\"368\"><strong data-start=\"308\" data-end=\"368\">Ideal para nutricionistas aut&ocirc;nomos que est&atilde;o come&ccedil;ando.</strong></p>\r\n<p data-start=\"370\" data-end=\"385\"><strong data-start=\"370\" data-end=\"385\">Benef&iacute;cios:</strong></p>\r\n<ul data-start=\"386\" data-end=\"670\">\r\n<li data-start=\"386\" data-end=\"428\">\r\n<p data-start=\"388\" data-end=\"428\">👩&zwj;💻 Cadastro de at&eacute; <strong data-start=\"410\" data-end=\"426\">30 pacientes</strong></p>\r\n</li>\r\n<li data-start=\"429\" data-end=\"482\">\r\n<p data-start=\"431\" data-end=\"482\">📋 <strong data-start=\"434\" data-end=\"454\">Anamnese digital</strong> com campos personalizados</p>\r\n</li>\r\n<li data-start=\"483\" data-end=\"532\">\r\n<p data-start=\"485\" data-end=\"532\">🍎 <strong data-start=\"488\" data-end=\"530\">Montagem simples de planos alimentares</strong></p>\r\n</li>\r\n<li data-start=\"533\" data-end=\"585\">\r\n<p data-start=\"535\" data-end=\"585\">📅 <strong data-start=\"538\" data-end=\"555\">Agenda online</strong> com notifica&ccedil;&otilde;es por e-mail</p>\r\n</li>\r\n<li data-start=\"586\" data-end=\"626\">\r\n<p data-start=\"588\" data-end=\"626\">💾 <strong data-start=\"591\" data-end=\"624\">Armazenamento seguro em nuvem</strong></p>\r\n</li>\r\n<li data-start=\"627\" data-end=\"670\">\r\n<p data-start=\"629\" data-end=\"670\">📈 Relat&oacute;rios b&aacute;sicos de acompanhamento</p>\r\n</li>\r\n</ul>\r\n<p data-start=\"672\" data-end=\"774\"><strong data-start=\"672\" data-end=\"688\">Diferencial:</strong><br data-start=\"688\" data-end=\"691\">👉 Tudo o que voc&ecirc; precisa para come&ccedil;ar o atendimento profissional sem complica&ccedil;&atilde;o.</p>',NULL),(7,'fa-briefcase','Plano Profissional',59.99,'<p data-start=\"811\" data-end=\"876\"><strong data-start=\"811\" data-end=\"876\">Perfeito para nutricionistas com carteira ativa de pacientes.</strong></p>\r\n<p data-start=\"878\" data-end=\"893\"><strong data-start=\"878\" data-end=\"893\">Benef&iacute;cios:</strong></p>\r\n<ul data-start=\"894\" data-end=\"1241\">\r\n<li data-start=\"894\" data-end=\"932\">\r\n<p data-start=\"896\" data-end=\"932\">👥 Cadastro ilimitado de pacientes</p>\r\n</li>\r\n<li data-start=\"933\" data-end=\"1005\">\r\n<p data-start=\"935\" data-end=\"1005\">💡 <strong data-start=\"938\" data-end=\"1003\">Planos alimentares personalizados com biblioteca de alimentos</strong></p>\r\n</li>\r\n<li data-start=\"1006\" data-end=\"1073\">\r\n<p data-start=\"1008\" data-end=\"1073\">📱 <strong data-start=\"1011\" data-end=\"1030\">App do paciente</strong> (visualiza plano, lembretes e progresso)</p>\r\n</li>\r\n<li data-start=\"1074\" data-end=\"1132\">\r\n<p data-start=\"1076\" data-end=\"1132\">🧾 <strong data-start=\"1079\" data-end=\"1130\">Emiss&atilde;o de recibos e controle financeiro b&aacute;sico</strong></p>\r\n</li>\r\n<li data-start=\"1133\" data-end=\"1200\">\r\n<p data-start=\"1135\" data-end=\"1200\">📊 <strong data-start=\"1138\" data-end=\"1162\">Relat&oacute;rios avan&ccedil;ados</strong> de evolu&ccedil;&atilde;o e m&eacute;tricas nutricionais</p>\r\n</li>\r\n<li data-start=\"1201\" data-end=\"1241\">\r\n<p data-start=\"1203\" data-end=\"1241\">🗓️ <strong data-start=\"1207\" data-end=\"1239\">Integra&ccedil;&atilde;o com Google Agenda</strong></p>\r\n</li>\r\n</ul>\r\n<p data-start=\"1243\" data-end=\"1358\"><strong data-start=\"1243\" data-end=\"1259\">Diferencial:</strong><br data-start=\"1259\" data-end=\"1262\">👉 Tudo integrado em um s&oacute; lugar &mdash; simplifique sua rotina e aumente a fideliza&ccedil;&atilde;o dos pacientes.</p>',NULL),(8,'fa-gem','Plano Premium',79.99,'<p data-start=\"1390\" data-end=\"1443\"><strong data-start=\"1390\" data-end=\"1443\">Feito para cl&iacute;nicas e equipes multidisciplinares.</strong></p>\r\n<p data-start=\"1445\" data-end=\"1460\"><strong data-start=\"1445\" data-end=\"1460\">Benef&iacute;cios:</strong></p>\r\n<ul data-start=\"1461\" data-end=\"1894\">\r\n<li data-start=\"1461\" data-end=\"1521\">\r\n<p data-start=\"1463\" data-end=\"1521\">🧑&zwj;⚕️ <strong data-start=\"1469\" data-end=\"1496\">M&uacute;ltiplos profissionais</strong> com perfis individuais</p>\r\n</li>\r\n<li data-start=\"1522\" data-end=\"1590\">\r\n<p data-start=\"1524\" data-end=\"1590\">🏢 <strong data-start=\"1527\" data-end=\"1557\">Gest&atilde;o completa de cl&iacute;nica</strong> (salas, hor&aacute;rios, secret&aacute;rias)</p>\r\n</li>\r\n<li data-start=\"1591\" data-end=\"1671\">\r\n<p data-start=\"1593\" data-end=\"1671\">💰 <strong data-start=\"1596\" data-end=\"1628\">Controle financeiro avan&ccedil;ado</strong> com relat&oacute;rios de lucro e fluxo de caixa</p>\r\n</li>\r\n<li data-start=\"1672\" data-end=\"1724\">\r\n<p data-start=\"1674\" data-end=\"1724\">📲 <strong data-start=\"1677\" data-end=\"1722\">App personalizado com logotipo da cl&iacute;nica</strong></p>\r\n</li>\r\n<li data-start=\"1725\" data-end=\"1789\">\r\n<p data-start=\"1727\" data-end=\"1789\">🔗 <strong data-start=\"1730\" data-end=\"1787\">Integra&ccedil;&atilde;o com balan&ccedil;as inteligentes e apps de treino</strong></p>\r\n</li>\r\n<li data-start=\"1790\" data-end=\"1843\">\r\n<p data-start=\"1792\" data-end=\"1843\">🧠 <strong data-start=\"1795\" data-end=\"1841\">An&aacute;lise automatizada de dados nutricionais</strong></p>\r\n</li>\r\n<li data-start=\"1844\" data-end=\"1894\">\r\n<p data-start=\"1846\" data-end=\"1894\">☁️ <strong data-start=\"1849\" data-end=\"1892\">Backup di&aacute;rio e suporte priorit&aacute;rio 24h</strong></p>\r\n</li>\r\n</ul>\r\n<p data-start=\"1896\" data-end=\"2024\"><strong data-start=\"1896\" data-end=\"1912\">Diferencial:</strong><br data-start=\"1912\" data-end=\"1915\">👉 Uma plataforma completa para escalar sua cl&iacute;nica e oferecer experi&ecirc;ncias de alto n&iacute;vel aos seus pacientes.</p>',NULL),(9,'fa-gem','Plano Premium',79.99,'<p data-start=\"1390\" data-end=\"1443\"><strong data-start=\"1390\" data-end=\"1443\">Feito para cl&iacute;nicas e equipes multidisciplinares.</strong></p>\r\n<p data-start=\"1445\" data-end=\"1460\"><strong data-start=\"1445\" data-end=\"1460\">Benef&iacute;cios:</strong></p>\r\n<ul data-start=\"1461\" data-end=\"1894\">\r\n<li data-start=\"1461\" data-end=\"1521\">\r\n<p data-start=\"1463\" data-end=\"1521\">🧑&zwj;⚕️ <strong data-start=\"1469\" data-end=\"1496\">M&uacute;ltiplos profissionais</strong> com perfis individuais</p>\r\n</li>\r\n<li data-start=\"1522\" data-end=\"1590\">\r\n<p data-start=\"1524\" data-end=\"1590\">🏢 <strong data-start=\"1527\" data-end=\"1557\">Gest&atilde;o completa de cl&iacute;nica</strong> (salas, hor&aacute;rios, secret&aacute;rias)</p>\r\n</li>\r\n<li data-start=\"1591\" data-end=\"1671\">\r\n<p data-start=\"1593\" data-end=\"1671\">💰 <strong data-start=\"1596\" data-end=\"1628\">Controle financeiro avan&ccedil;ado</strong> com relat&oacute;rios de lucro e fluxo de caixa</p>\r\n</li>\r\n<li data-start=\"1672\" data-end=\"1724\">\r\n<p data-start=\"1674\" data-end=\"1724\">📲 <strong data-start=\"1677\" data-end=\"1722\">App personalizado com logotipo da cl&iacute;nica</strong></p>\r\n</li>\r\n<li data-start=\"1725\" data-end=\"1789\">\r\n<p data-start=\"1727\" data-end=\"1789\">🔗 <strong data-start=\"1730\" data-end=\"1787\">Integra&ccedil;&atilde;o com balan&ccedil;as inteligentes e apps de treino</strong></p>\r\n</li>\r\n<li data-start=\"1790\" data-end=\"1843\">\r\n<p data-start=\"1792\" data-end=\"1843\">🧠 <strong data-start=\"1795\" data-end=\"1841\">An&aacute;lise automatizada de dados nutricionais</strong></p>\r\n</li>\r\n<li data-start=\"1844\" data-end=\"1894\">\r\n<p data-start=\"1846\" data-end=\"1894\">☁️ <strong data-start=\"1849\" data-end=\"1892\">Backup di&aacute;rio e suporte priorit&aacute;rio 24h</strong></p>\r\n</li>\r\n</ul>\r\n<p data-start=\"1896\" data-end=\"2024\"><strong data-start=\"1896\" data-end=\"1912\">Diferencial:</strong><br data-start=\"1912\" data-end=\"1915\">👉 Uma plataforma completa para escalar sua cl&iacute;nica e oferecer experi&ecirc;ncias de alto n&iacute;vel aos seus pacientes.</p>',NULL);
/*!40000 ALTER TABLE `pricing` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-10-18 11:40:59
