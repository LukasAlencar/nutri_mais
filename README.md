📄 README.md
# Nutri+ - Sistema de Gestão para Nutricionistas

Sistema web desenvolvido em **PHP puro** com MySQL, focado em gerenciamento de conteúdo e funcionalidades para nutricionistas.  

---

## 🔹 Requisitos

- PHP >= 7.4
- MySQL / MariaDB
- Apache / Nginx
- Composer (para gerenciamento de dependências)

---

## 🔹 Instalação

### 1. Clonar o projeto

```bash
git clone https://github.com/seu-usuario/nutrimais.git
cd nutrimais

2. Instalar dependências via Composer
composer install


Isso instalará a biblioteca vlucas/phpdotenv para gerenciar variáveis de ambiente.

3. Configurar variáveis de ambiente

Crie um arquivo .env na raiz do projeto:

DB_HOST=localhost
DB_USER=root
DB_PASS=12345678
DB_NAME=nutri_mais


Ajuste os valores de acordo com seu ambiente local.

4. Criar banco de dados

Importe o SQL inicial que está na pasta sql/init.sql:

mysql -u root -p nutri_mais < sql/init.sql

5. Configurar Apache

Aponte o DocumentRoot para nutrimais/public

Certifique-se que a pasta upload/ e admin/upload/ tenham permissão de escrita:

chmod -R 755 upload/
chmod -R 755 admin/upload/

🔹 Estrutura do Projeto
nutrimais/
├─ admin/sections      # Sections de gerenciamento (hero, about, features, pricing, faq)
├─ public/             # Frontend público
├─ sql/                # Script de inicialização do banco
├─ vendor/             # Dependências do Composer
├─ .env                # Variáveis de ambiente
├─ db.php              # Conexão com banco usando .env
└─ composer.json

🔹 Uso

Acesse http://localhost/nutrimais/public para ver a página pública

Acesse http://localhost/nutrimais/admin/sections/ para gerenciar conteúdo

🔹 Boas práticas

Credenciais não devem ser versionadas.

Use .env para todas variáveis sensíveis.

Imagens enviadas ficam na pasta upload/ ou admin/upload/.

🔹 Licença

MIT License