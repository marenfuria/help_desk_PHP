<?php
// Processamento de Cadastro de Chamado

require_once __DIR__ . '/../config/database.php';

// Verificar se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// Obter dados do formulário
$titulo = trim($_POST['titulo'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$prioridade = $_POST['prioridade'] ?? 'baixa';
$status = $_POST['status'] ?? 'aberto';

// Validar campos obrigatórios
if (empty($titulo) || empty($descricao)) {
    header('Location: ../cadastrar.php?erro=' . urlencode('Preencha todos os campos obrigatórios'));
    exit;
}

// Inserir no banco de dados
$sql = "INSERT INTO chamados (titulo, descricao, prioridade, status) VALUES (:titulo, :descricao, :prioridade, :status)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':titulo' => $titulo,
    ':descricao' => $descricao,
    ':prioridade' => $prioridade,
    ':status' => $status
]);

header('Location: ../index.php?sucesso=' . urlencode('Chamado cadastrado com sucesso'));
exit;
