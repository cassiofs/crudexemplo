# CRUD em PHP + PDO + MySQL + API REST (Versão Didática)

Este projeto é um **CRUD completo** desenvolvido em **PHP**, utilizando **PDO** para acesso seguro ao MySQL, seguindo boas práticas de organização e segurança.  
É ideal para fins **didáticos**, especialmente em disciplinas de Banco de Dados Relacional, Programação Web e Desenvolvimento de Sistemas.

---

## Recursos Implementados

- CRUD completo (Create, Read, Update, Delete)
- PDO (prevenção contra SQL Injection)
- Padrão Repository (separação de responsabilidades)
- Estrutura organizada e fácil de entender
- Interface simples usando Bootstrap
- API REST completa (GET, POST, PUT, DELETE)
- Suporte a JSON
- Compatível com XAMPP / Laragon / Servidor PHP embutido

---

## **Estrutura de Pastas**

crudexemplo/
│
├── config.php
├── api.php
│
├── src/
│ ├── Pessoa.php
│ └── PessoaRepository.php
│
└── public/
└── index.php

yaml
Copiar código

---

## **Requisitos**

- PHP 7.4 ou superior  
- MySQL ou MariaDB  
- XAMPP, Laragon ou PHP CLI  
- Navegador web  
- (Opcional) VS Code + extensão REST Client ou Thunder Client

---

## **Instalação**

### 1️⃣ Clone o repositório

```bash
git clone https://github.com/seuusuario/crudexemplo.git
cd crudexemplo
2️⃣ Crie o banco de dados e a tabela
Acesse seu phpMyAdmin ou MySQL CLI e execute:

sql
Copiar código
CREATE TABLE pessoas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL
);
3️⃣ Configure o acesso ao MySQL
Edite o arquivo:

arduino
Copiar código
config.php
E insira suas credenciais:

php
Copiar código
define('DB_HOST', 'localhost');
define('DB_NAME', 'seubanco');
define('DB_USER', 'root');
define('DB_PASS', '');
▶️ Como Rodar o Projeto
✅ Opção 1 — XAMPP / Laragon (recomendado)
Coloque o projeto em:

makefile
Copiar código
C:\xampp\htdocs\crudexemplo
Inicie Apache e MySQL no painel do XAMPP.

Acesse no navegador:

ruby
Copiar código
http://localhost/crudexemplo/public/
✅ Opção 2 — Servidor PHP Embutido
No terminal dentro da pasta:

bash
Copiar código
php -S localhost:8000 -t public
Acesse:

arduino
Copiar código
http://localhost:8000
🌐 API REST — Endpoints
A API está no arquivo:

Copiar código
api.php
E responde em JSON.

✅ GET — Listar todas as pessoas
bash
Copiar código
curl http://localhost/crudexemplo/api.php
✅ GET — Buscar por ID
bash
Copiar código
curl http://localhost/crudexemplo/api.php?id=1
✅ POST — Criar
bash
Copiar código
curl -X POST http://localhost/crudexemplo/api.php ^
  -H "Content-Type: application/json" ^
  -d "{\"nome\":\"Ana Silva\",\"email\":\"ana@example.com\"}"
✅ PUT — Atualizar
bash
Copiar código
curl -X PUT http://localhost/crudexemplo/api.php ^
  -H "Content-Type: application/json" ^
  -d "{\"id\":1,\"nome\":\"Ana Atualizada\",\"email\":\"ana.new@example.com\"}"
✅ DELETE — Excluir
bash
Copiar código
curl -X DELETE "http://localhost/crudexemplo/api.php?id=1"
✅ Segurança Implementada
PDO com prepared statements

Escape de saída com htmlspecialchars

Validação básica do lado do servidor

Token CSRF nos formulários da interface web

CORS liberado apenas para fins didáticos

👨‍💻 Tecnologias Utilizadas
PHP

PDO

MySQL

Bootstrap 5

CURL / Invoke-RestMethod

HTML / CSS

📚 Objetivo Didático
Este projeto foi desenvolvido para ensinar:

Relação entre SQL e código

Arquitetura de aplicações com camadas

Boas práticas com PDO

Como estruturar um CRUD real

Como criar uma API REST em PHP

Como consumir APIs com cURL

Licença
Este projeto é livre para uso acadêmico e educacional.
Use, copie, modifique e distribua à vontade.

Créditos
Projeto desenvolvido para fins educacionais por [Seu Nome].
Sinta-se livre para contribuir, abrir issues ou sugerir melhorias!