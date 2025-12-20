# 🧑‍💼 Sistema de Gestão de Pessoas — CRUD Completo (PHP + MySQL)

Este projeto consiste em um **Sistema de Gestão de Pessoas**, desenvolvido para simular um **cenário real de uso corporativo**, onde é necessário cadastrar, consultar, atualizar e remover informações de colaboradores de forma **eficiente, segura e sem recarregamento de página**.

O sistema foi desenvolvido como parte de um **teste técnico para Desenvolvedor(a) Full Stack (PHP/MySQL)**, com o objetivo de demonstrar domínio em **frontend, backend, banco de dados, integração entre camadas, boas práticas de desenvolvimento e organização de código**.

A aplicação foi pensada para contextos reais de negócio, como **gestão de equipes, RH e sistemas administrativos**, podendo ser facilmente adaptada para empresas de diferentes segmentos.

---

## 🧩 Funcionalidades

✔ Cadastro de pessoas  
✔ Listagem completa de registros  
✔ Edição de dados via modal  
✔ Exclusão de registros  
✔ Operações assíncronas utilizando Fetch API  
✔ Interface moderna e responsiva  
✔ API RESTful desenvolvida em PHP  
✔ Integração com banco de dados MySQL  
✔ Segurança no acesso aos dados com Prepared Statements  

---

## 🧠 Arquitetura e Decisões Técnicas

O projeto foi estruturado com **separação clara de responsabilidades**, dividindo frontend, backend e banco de dados.

- O **frontend** é responsável apenas pela interface e experiência do usuário, consumindo a API via **Fetch API**, sem recarregar a página.
- O **backend** expõe uma **API RESTful em PHP**, concentrando a lógica de negócio e o acesso ao banco de dados.
- O **banco de dados MySQL** é acessado exclusivamente pelo backend, garantindo segurança e organização.

Essa abordagem facilita a **manutenção**, **escalabilidade** e futura evolução do sistema para novos módulos ou integrações.

---

## 🛠 Tecnologias Utilizadas

### Frontend
- HTML5  
- CSS3  
- JavaScript (Fetch API)  
- Modal customizado  
- Layout responsivo seguindo wireframe corporativo  

### Backend
- PHP 8+  
- API RESTful  
- PDO com Prepared Statements (proteção contra SQL Injection)  

### Banco de Dados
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
└── README.md
```

A estrutura foi organizada para manter o código limpo, legível e fácil de evoluir.

---

## 🗄 Banco de Dados

Crie um banco de dados chamado `teste_fullstack` e execute o script abaixo:

```sql
CREATE TABLE pessoas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cpf VARCHAR(14) NOT NULL,
    idade INT NOT NULL,
    data_criacao DATETIME DEFAULT CURRENT_TIMESTAMP
);
```
---

 ## ▶️ Como Rodar o Projeto Localmente
📌 Pré-requisitos
PHP 8 ou superior
MySQL 8
MAMP (macOS)
Também compatível com XAMPP/WAMP em outros sistemas, com ajustes de caminho e porta.

---

## 📂 Configuração do Projeto
Clone ou baixe este repositório:
```
git clone https://github.com/woody-m/gestao-pessoas-crud-php.git
```
Copie a pasta do projeto para o diretório do MAMP:
```
/Applications/MAMP/htdocs/
```
Certifique-se de que o nome da pasta seja:
```
crud-pessoas-php
```
---

## 🗄 Configuração do Banco de Dados
Inicie os servidores Apache e MySQL pelo MAMP.
Crie o banco de dados:
```
CREATE DATABASE teste_fullstack;
```
Selecione o banco teste_fullstack e execute o script da tabela pessoas (acima).
Verifique o arquivo de conexão:
```
config/database.php
```
Ajuste usuário, senha ou porta se necessário
(padrão MAMP: usuário root, senha root).

---

## 🌐 Executando a Aplicação
Acesse a interface do sistema:
```http://localhost:8888/crud-pessoas-php/frontend/index.html```
A API REST estará disponível em:
```http://localhost:8888/crud-pessoas-php/api/pessoas.php```

---

## 🔥 Endpoints da API
🔹 GET /api/pessoas.php
Retorna todas as pessoas cadastradas em formato JSON.

---

🔹 POST /api/pessoas.php
Cadastra uma nova pessoa.
Body (JSON):
```
{
  "nome": "Bruna",
  "cpf": "000.000.000-00",
  "idade": 30
}
```
🔹 PUT /api/pessoas.php
Atualiza uma pessoa existente.
Body (JSON):
```
{
  "id": 1,
  "nome": "João Atualizado",
  "cpf": "123.123.123-99",
  "idade": 40
}
```
🔹 DELETE /api/pessoas.php
Remove uma pessoa.
Body:
```
id=1
```
---

## 🧪 Testes Realizados
Foram realizados testes manuais completos, validando:
✔ Cadastro de registros
✔ Edição e atualização dinâmica dos dados
✔ Exclusão de registros
✔ Funcionamento correto dos modais
✔ Atualização da interface sem recarregamento da página
✔ Comunicação correta entre frontend e API
✔ Validação da API utilizando Insomnia/Postman
✔ Teste completo aprovadp

---

## 🚀 Próximas Evoluções
Possíveis melhorias futuras:
Autenticação de usuários
Controle de permissões (admin/usuário)
Paginação e filtros avançados
Dashboard gerencial
Logs de operações
Testes automatizados
Integração com outros sistemas via API.

---
👩🏻‍💻 Desenvolvido por
Bruna Woodymila Siqueira Lopes

---
