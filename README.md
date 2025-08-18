# Desafio PHP - Laravel - Tenant

## 1. Visão Geral do Projeto

Este projeto é uma aplicação web desenvolvida em PHP com o framework Laravel, que implementa um CRUD (Create, Read, Update, Delete) de transações financeiras. O principal objetivo é demonstrar o domínio de conceitos essenciais do Laravel, como o sistema de migrações, Eloquent ORM, rotas de recurso e, principalmente, a arquitetura multi-tenant.

A aplicação permite aos usuários:

- Realizar login e logout.
    
- Visualizar uma lista de suas próprias transações.
    
- Buscar transações por valor, status ou data.
    
- Criar, visualizar, editar e excluir (soft delete) transações.
    
- Fazer upload de documentos (PDFs ou imagens) para comprovar transações.
    

## 2. Instalação e Configuração

Siga os passos abaixo para configurar e rodar o projeto em seu ambiente local.

### Pré-requisitos

- PHP >= 8.3
    
- Composer
    
- PostgreSQL (ou SQLite, conforme a configuração)
    

### Passos de Instalação

1. Clone o repositório do Git:
    
    ```
    git clone [url_do_seu_repositorio]
    cd [nome_do_seu_repositorio]
    
    ```
    
2. Instale as dependências do Composer:
    
    ```
    composer install
    
    ```
    
3. Copie o arquivo de exemplo do ambiente e gere a chave de criptografia:
    
    ```
    cp .env.example .env
    php artisan key:generate
    
    ```
    
4. Configure as credenciais do seu banco de dados no arquivo `.env`. Por exemplo, para PostgreSQL:
    
    ```
    DB_CONNECTION=pgsql
    DB_HOST=127.0.0.1
    DB_PORT=5432
    DB_DATABASE=tenant_financeiro
    DB_USERNAME=postgres
    DB_PASSWORD=sua_senha_aqui
    
    ```
    
    Ou para SQLite:
    
    ```
    DB_CONNECTION=sqlite
    # Não é necessário preencher as outras informações para SQLite
    
    ```
    
5. Crie o link simbólico para a pasta de armazenamento público, permitindo que os documentos sejam acessados:
    
    ```
    php artisan storage:link
    
    ```
    
6. Execute as migrações para criar as tabelas do banco de dados e rode o seeder para popular com dados de teste:
    
    ```
    php artisan migrate:fresh --seed
    
    ```
    

## 3. Como Rodar a Aplicação

Para iniciar o servidor de desenvolvimento do Laravel, execute o seguinte comando:

```
php artisan serve

```

A aplicação estará disponível em `http://127.0.0.1:8000`.

## 4. Credenciais de Teste

O seeder do projeto cria dois usuários com credenciais fixas para facilitar a demonstração da funcionalidade multi-tenant:

- **Usuário 1:**
    
    - **E-mail:** `gqueirogat@gmail.com`
        
    - **Senha:** `123456`
        
- **Usuário 2:**
    
    - **E-mail:** `maria@gmail.com`
        
    - **Senha:** `654321`
        

Além disso, 10 usuários aleatórios são criados com senhas aleatórias.

## 5. Arquitetura Multi-Tenant

A funcionalidade multi-tenant foi implementada utilizando o conceito de **separação de dados por colunas**. Cada transação é associada a um `user_id`, garantindo que os usuários autenticados só possam acessar os dados que lhes pertencem.

- No `TransactionController`, todas as consultas são filtradas por `where('user_id', Auth::id())`.
    
- A demonstração no vídeo prova essa funcionalidade ao fazer login com dois usuários diferentes e mostrar que suas listas de transações são isoladas.
    
## 6. Demonstração em Vídeo

A demonstração do projeto está disponível em:

- [[Link do seu vídeo no YouTube ou outra plataforma](https://drive.google.com/drive/folders/1zNBN-V7hEglt1R8dv1mUXPXC2aWm1-Lg?usp=sharing)]


