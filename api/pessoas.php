<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require "../config/database.php";

$method = $_SERVER["REQUEST_METHOD"];

/* ===============================
FUNÇÃO PARA LER DADOS DA REQUISIÇÃO
================================*/
function getRequestData() {
$raw = file_get_contents("php://input");

if ($_SERVER["REQUEST_METHOD"] === "DELETE") {
$data = [];
parse_str($raw, $data);
return $data;
}

return json_decode($raw, true);
}

switch ($method) {

/* ===============================
GET - LISTAR
=================================*/
case "GET":
$sql = "SELECT id, nome, cpf, idade, data_criacao FROM pessoas ORDER BY id DESC";
$result = $conn->query($sql);

$pessoas = [];
while ($row = $result->fetch_assoc()) {
$pessoas[] = $row;
}

echo json_encode($pessoas);
break;

/* ===============================
POST - CRIAR
=================================*/
case "POST":
$data = getRequestData();

$nome = $data["nome"] ?? "";
$cpf = $data["cpf"] ?? "";
$idade = isset($data["idade"]) ? (int)$data["idade"] : null;

$stmt = $conn->prepare(
"INSERT INTO pessoas (nome, cpf, idade, data_criacao) VALUES (?, ?, ?, NOW())"
);
$stmt->bind_param("ssi", $nome, $cpf, $idade);

if ($stmt->execute()) {
echo json_encode(["success" => true, "message" => "Pessoa cadastrada com sucesso!"]);
} else {
echo json_encode(["success" => false, "error" => $stmt->error]);
}

$stmt->close();
break;

/* ===============================
PUT - EDITAR (CORRIGIDO)
=================================*/
case "PUT":
$data = getRequestData();

$id = isset($data["id"]) ? (int)$data["id"] : 0;
$nome = $data["nome"] ?? "";
$cpf = $data["cpf"] ?? "";
$idade = isset($data["idade"]) ? (int)$data["idade"] : 0;

if ($id <= 0) {
echo json_encode(["success" => false, "error" => "ID inválido"]);
break;
}

$stmt = $conn->prepare(
"UPDATE pessoas SET nome = ?, cpf = ?, idade = ? WHERE id = ?"
);
$stmt->bind_param("ssii", $nome, $cpf, $idade, $id);

if ($stmt->execute()) {
echo json_encode(["success" => true, "message" => "Pessoa atualizada com sucesso!"]);
} else {
echo json_encode(["success" => false, "error" => $stmt->error]);
}

$stmt->close();
break;

/* ===============================
DELETE - EXCLUIR
=================================*/
case "DELETE":
$data = getRequestData();
$id = isset($data["id"]) ? (int)$data["id"] : 0;

$stmt = $conn->prepare("DELETE FROM pessoas WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
echo json_encode(["success" => true, "message" => "Pessoa excluída com sucesso!"]);
} else {
echo json_encode(["success" => false, "error" => $stmt->error]);
}

$stmt->close();
break;

case "OPTIONS":
http_response_code(200);
break;
}
?>