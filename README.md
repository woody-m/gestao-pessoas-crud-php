# Sistema de Gestão de Pessoas (CRUD Completo)

Este projeto foi desenvolvido como parte de um **teste técnico para Desenvolvedor(a) Full Stack (PHP/MySQL)**.  
O objetivo é demonstrar domínio em **frontend, backend, banco de dados**, integração entre camadas, boas práticas e organização de código.

---

## 🧩 Funcionalidades

✔ Cadastro de pessoa  
✔ Listagem completa  
✔ Edição via modal  
✔ Exclusão  
✔ Operações assíncronas com Fetch API  
✔ Interface moderna e responsiva  
✔ API RESTful em PHP  
✔ Banco de dados MySQL integrado  
✔ Segurança com Prepared Statements  

---

## 🛠 Tecnologias Utilizadas

### **Frontend**
- HTML5  
- CSS3  
- JavaScript (Fetch API)  
- Modal customizado  
- Layout responsivo seguindo wireframe corporativo  

### **Backend**
- PHP 8+  
- API RESTful  
- Prepared Statements (seguro contra SQL Injection)  

### **Banco de Dados**
- MySQL 8  
- Tabela `pessoas`  
- Colunas: `id`, `nome`, `cpf`, `idade`, `data_criacao`  

---

## 📁 Estrutura de Pastas

```
crud-pessoas-php/
├── api/
│ └── pessoas.php -> API RESTful (CRUD completo)
├── config/
│ └── database.php -> Conexão com MySQL
├── frontend/
│ ├── index.html -> Interface principal
│ ├── style.css -> Estilização completa
│ └── script.js -> Lógica do frontend (Fetch API)
└── README.m
```

---

## 🗄 Banco de Dados

Crie um banco chamado **teste_fullstack** e execute:

```sql
CREATE TABLE pessoas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cpf VARCHAR(14) NOT NULL,
    idade INT NOT NULL,
    data_criacao DATETIME DEFAULT CURRENT_TIMESTAMP
);

---

Como Rodar o Projeto (MAMP)

Instale o MAMP no macOS.
Copie a pasta do projeto para:
/Applications/MAMP/htdocs/
Inicie o servidor Apache e MySQL pelo MAMP.
Abra o navegador em:
http://localhost:8888/crud-pessoas-php/frontend/index.html
A API estará disponível em:
http://localhost:8888/crud-pessoas-php/api/pessoas.php

---

🔥 Endpoints da API

GET /api/pessoas.php
Retorna todas as pessoas em JSON.
POST /api/pessoas.php
Cadastra uma nova pessoa.
Body JSON:
{
  "nome": "Bruna",
  "cpf": "000.000.000-00",
  "idade": 30
}
PUT /api/pessoas.php
Atualiza uma pessoa existente.
Body JSON:
{
  "id": 1,
  "nome": "João Atualizado",
  "cpf": "123.123.123-99",
  "idade": 40
}
DELETE /api/pessoas.php
Remove uma pessoa.
Body:
id=1

---


🧪 Testes Realizados

Cadastro funcionando
Edição funcionando
Alteração de idade funcionando
Exclusão funcionando
Modal responsivo
Página sem recarregar
API validada com Insomnia/Postman
Teste completo aprovado

---

👩🏻‍💻 Desenvolvido por
Bruna Woodymila Siqueira Lopes 
Desenvolvedora Full Stack.
