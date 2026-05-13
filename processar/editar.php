<?php
// Processamento de Edição de Chamado

require_once __DIR__ . '/../config/database.php';

// Verificar se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// Obter dados do formulário
$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$titulo = trim($_POST['titulo'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$prioridade = $_POST['prioridade'] ?? 'baixa';
$status = $_POST['status'] ?? 'aberto';

// Validar ID
if (!$id) {
    header('Location: ../index.php?erro=' . urlencode('ID inválido'));
    exit;
}

// Validar campos obrigatórios
if (empty($titulo) || empty($descricao)) {
    header('Location: ../editar.php?id=' . $id . '&erro=' . urlencode('Preencha todos os campos obrigatórios'));
    exit;
}

// Atualizar no banco de dados
$sql = "UPDATE chamados SET titulo = :titulo, descricao = :descricao, prioridade = :prioridade, status = :status WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':titulo' => $titulo,
    ':descricao' => $descricao,
    ':prioridade' => $prioridade,
    ':status' => $status,
    ':id' => $id
]);

header('Location: ../index.php?sucesso=' . urlencode('Chamado atualizado com sucesso'));
exit;
