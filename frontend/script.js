const API_URL = "http://localhost:8888/crud-pessoas-php/api/pessoas.php";

const lista = document.getElementById("lista");
const modal = document.getElementById("modal");
const cancelarBtn = document.getElementById("cancelar");

/* ==============================
REQUISIÇÃO GENÉRICA
==============================*/
async function api(method, data = null) {
const config = { method };

if (method === "DELETE") {
config.headers = { "Content-Type": "application/x-www-form-urlencoded" };
config.body = `id=${data.id}`;
} else if (data) {
config.headers = { "Content-Type": "application/json" };
config.body = JSON.stringify(data);
}

const res = await fetch(API_URL, config);
return res.json();
}

/* ==============================
LISTAR
==============================*/
async function carregarPessoas() {
const pessoas = await api("GET");

lista.innerHTML = pessoas.length === 0
? "<tr><td colspan='4'>Nenhum cadastro encontrado.</td></tr>"
: pessoas.map(p => `
<tr>
<td>${p.nome}</td>
<td>${p.cpf}</td>
<td>${p.idade}</td>
<td>
<div class="acoes">
<button class='btn btn-azul' data-editar='${p.id}'>Editar</button>
<button class='btn btn-vermelho' data-excluir='${p.id}'>Excluir</button>
</div>
</td>
</tr>
`).join("");
}

/* ==============================
CADASTRAR
==============================*/
document.getElementById("formPessoa").addEventListener("submit", async (e) => {
e.preventDefault();

await api("POST", {
nome: nome.value,
cpf: cpf.value,
idade: parseInt(idade.value)
});

e.target.reset();
carregarPessoas();
});

/* ==============================
EDITAR OU EXCLUIR
==============================*/
lista.addEventListener("click", async (e) => {
if (e.target.dataset.editar) {
const id = e.target.dataset.editar;

const pessoas = await api("GET");
const pessoa = pessoas.find(p => p.id == id);

document.getElementById("edit-id").value = pessoa.id;
document.getElementById("edit-nome").value = pessoa.nome;
document.getElementById("edit-cpf").value = pessoa.cpf;
document.getElementById("edit-idade").value = pessoa.idade;

modal.style.display = "flex";
}

if (e.target.dataset.excluir) {
const id = e.target.dataset.excluir;
await api("DELETE", { id });
carregarPessoas();
}
});

/* ==============================
FECHAR MODAL
==============================*/
cancelarBtn.addEventListener("click", () => {
modal.style.display = "none";
});

/* ==============================
SALVAR EDIÇÃO (PUT CORRIGIDO)
==============================*/
document.getElementById("formEditar").addEventListener("submit", async (e) => {
e.preventDefault();

const id = parseInt(document.getElementById("edit-id").value);
const nome = document.getElementById("edit-nome").value.trim();
const cpf = document.getElementById("edit-cpf").value.trim();
const idade = parseInt(document.getElementById("edit-idade").value);

await api("PUT", {
id,
nome,
cpf,
idade
});

modal.style.display = "none";
carregarPessoas();
});

/* ==============================
INICIAR
==============================*/
carregarPessoas();
