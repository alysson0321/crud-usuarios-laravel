# Sistema CRUD de Usuários - Laravel

Aplicação web desenvolvida em **Laravel** para gerenciamento de usuários utilizando operações **CRUD (Create, Read, Update e Delete)**.

O projeto foi desenvolvido como prática de desenvolvimento **Full Stack**, utilizando **Laravel no back-end**, **MySQL como banco de dados** e **TailwindCSS no front-end**.

## Tecnologias utilizadas:

* PHP
* Laravel
* MySQL
* Tailwind CSS
* Vite
* XAMPP

## Funcionalidades:

O sistema permite:

* Criar novos usuários
* Listar usuários cadastrados
* Editar informações de usuários
* Excluir usuários
* Interface simples utilizando Tailwind CSS
* Persistência de dados utilizando MySQL

<img width="1365" height="653" alt="pág-inicial" src="https://github.com/user-attachments/assets/5e5ca57d-4aad-4af9-8dd5-145635de6495" />
<img width="1365" height="656" alt="pág-cadastro" src="https://github.com/user-attachments/assets/4a068a9e-777f-4084-b2a9-75662f4cc658" />
<img width="1365" height="654" alt="pág-editar" src="https://github.com/user-attachments/assets/d96217f0-fe00-423d-8509-5a1b24dfa42e" />
<img width="1365" height="652" alt="pág-detalhes" src="https://github.com/user-attachments/assets/087aef2b-b448-4843-9b07-4328872a3406" />

## Banco de Dados:

O banco de dados é gerenciado através do **Laravel Migrations**, permitindo criar e atualizar tabelas utilizando comandos Artisan.

Tabela principal:

* `users`

Campos utilizados:

* id
* name
* email
* created_at
* updated_at

## ⚙️ Como executar o projeto:

### 1️⃣ Clonar o repositório

```bash
git clone https://github.com/seu-usuario/nome-do-repositorio.git
```

### 2️⃣ Entrar na pasta do projeto

```bash
cd nome-do-repositorio
```

### 3️⃣ Instalar dependências do PHP

```bash
composer install
```

### 4️⃣ Instalar dependências do Node

```bash
npm install
```

### 5️⃣ Configurar o arquivo .env

Copie o arquivo de exemplo:

```bash
cp .env.example .env
```

Configure as informações do banco de dados:

```
DB_DATABASE=nome_do_banco
DB_USERNAME=root
DB_PASSWORD=
```

### 6️⃣ Gerar a chave da aplicação

```bash
php artisan key:generate
```

### 7️⃣ Executar as migrations

```bash
php artisan migrate
```

### 8️⃣ Rodar o servidor

```bash
php artisan serve
```

### 9️⃣ Rodar o Vite

```bash
npm run dev
```

A aplicação estará disponível em:

```
http://127.0.0.1:8000
```

## Estrutura do projeto:

Principais partes utilizadas:

```
app/
 └── Http/Controllers
      └── UserController.php

resources/views
 └── users
      ├── index.blade.php
      ├── create.blade.php
      └── edit.blade.php

database/migrations
 └── create_users_table.php

routes
 └── web.php
```

## Objetivo do projeto:

Este projeto foi desenvolvido com o objetivo de praticar:

* Estrutura MVC do Laravel
* Criação de CRUD completo
* Uso de migrations
* Integração com banco de dados MySQL
* Desenvolvimento de interfaces com Tailwind CSS

