# Sistema Help Desk - Gerenciamento de Chamados

Sistema web para gerenciamento de chamados (Help Desk) com CRUD completo, desenvolvido com PHP, MySQL e Bootstrap.

## Pré-requisitos

- **PHP** 7.4 ou superior
- **MySQL** 5.7 ou superior (ou MariaDB 10.3+)
- **XAMPP**, **WAMP**, **Laragon** ou qualquer servidor local com Apache + PHP + MySQL

## Passo a Passo para Configuração

### 1. Instalar o XAMPP (se ainda não tiver)

1. Baixe o XAMPP em [https://www.apachefriends.org](https://www.apachefriends.org)
2. Instale com as opções padrão
3. Abra o **XAMPP Control Panel**
4. Inicie os serviços **Apache** e **MySQL** clicando em "Start"

### 2. Copiar o projeto para a pasta do servidor

Copie a pasta `help_desk_P_internet` para dentro da pasta `htdocs` do XAMPP:

```
C:\xampp\htdocs\help_desk_P_internet
```

A estrutura final deve ficar assim:

```
C:\xampp\htdocs\help_desk_P_internet\
├── index.php
├── cadastrar.php
├── editar.php
├── config/
│   └── database.php
├── database/
│   └── schema.sql
├── includes/
│   └── functions.php
├── processar/
│   ├── cadastrar.php
│   ├── editar.php
│   └── excluir.php
└── views/
    ├── header.php
    └── footer.php
```

### 3. Criar o banco de dados

#### Opção A — Pelo phpMyAdmin (interface gráfica)

1. Abra o navegador e acesse: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. Clique na aba **SQL** no topo
3. Cole o conteúdo abaixo e clique em **Executar**:

```sql
CREATE DATABASE IF NOT EXISTS sistema_chamados;

USE sistema_chamados;

CREATE TABLE chamados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descricao TEXT,
    prioridade ENUM('baixa', 'media', 'alta') DEFAULT 'baixa',
    status ENUM('aberto', 'andamento', 'fechado') DEFAULT 'aberto',
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### Opção B — Pelo terminal (MySQL CLI)

1. Abra o terminal/prompt de comando
2. Acesse o MySQL:
   ```
   C:\xampp\mysql\bin\mysql -u root
   ```
3. Cole os comandos SQL acima e pressione Enter

### 4. Configurar a conexão com o banco

O arquivo `config/database.php` já vem configurado para o padrão do XAMPP:

| Parâmetro | Valor padrão |
|-----------|-------------|
| Host      | `localhost` |
| Banco     | `sistema_chamados` |
| Usuário   | `root` |
| Senha     | *(vazia)* |

> Se o seu MySQL usa senha, edite o arquivo `config/database.php` e altere a variável `$password`.

### 5. Acessar o sistema

Abra o navegador e acesse:

```
http://localhost/help_desk_P_internet
```

O sistema deve exibir a página de listagem de chamados.

## Como Usar

| Ação | Como fazer |
|------|-----------|
| **Criar chamado** | Clique em "+ Novo Chamado" e preencha o formulário |
| **Listar chamados** | A página inicial exibe todos os chamados |
| **Editar chamado** | Clique no botão "Editar" na linha do chamado |
| **Excluir chamado** | Clique no botão "Excluir" e confirme |
| **Filtrar por status** | Use os botões "Aberto", "Em Andamento", "Fechado" |
| **Ordenar por data** | Use os botões "Mais Recentes" / "Mais Antigos" |

## Solução de Problemas

| Problema | Solução |
|----------|---------|
| Página em branco | Verifique se Apache e MySQL estão rodando no XAMPP |
| Erro de conexão com banco | Confira se o banco `sistema_chamados` foi criado |
| Erro 404 | Verifique se a pasta está dentro de `htdocs` com o nome correto |
