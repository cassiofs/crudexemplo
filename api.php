<?php
// api.php (coloque na raiz do projeto)
require_once __DIR__ . '/src/PessoaRepository.php';
header('Content-Type: application/json; charset=utf-8');
$repo = new PessoaRepository();

$method = $_SERVER['REQUEST_METHOD'];
// Permitir CORS simples para testes (ajuste em produção)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($method === 'OPTIONS') { http_response_code(204); exit; }

$input = json_decode(file_get_contents('php://input'), true);

try {
    if ($method === 'GET') {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $p = $repo->find($id);
            if (!$p) { http_response_code(404); echo json_encode(['error'=>'Not found']); exit; }
            echo json_encode($p);
        } else {
            echo json_encode($repo->all());
        }
    } elseif ($method === 'POST') {
        $nome = trim($input['nome'] ?? '');
        $email = trim($input['email'] ?? '');
        if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(422); echo json_encode(['error'=>'Dados inválidos']); exit;
        }
        $id = $repo->create(new Pessoa(null, $nome, $email));
        http_response_code(201);
        echo json_encode(['id'=>$id, 'nome'=>$nome, 'email'=>$email]);
    } elseif ($method === 'PUT') {
        $id = (int)($input['id'] ?? 0);
        $nome = trim($input['nome'] ?? '');
        $email = trim($input['email'] ?? '');
        if ($id <= 0 || $nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(422); echo json_encode(['error'=>'Dados inválidos']); exit;
        }
        $p = $repo->find($id);
        if (!$p) { http_response_code(404); echo json_encode(['error'=>'Not found']); exit; }
        $p->nome = $nome; $p->email = $email;
        $repo->update($p);
        echo json_encode(['ok'=>true]);
    } elseif ($method === 'DELETE') {
        // aceitar ?id=1 ou body {"id":1}
        $id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($input['id'] ?? 0);
        if ($id <= 0) { http_response_code(422); echo json_encode(['error'=>'ID inválido']); exit; }
        $repo->delete($id);
        echo json_encode(['ok'=>true]);
    } else {
        http_response_code(405); echo json_encode(['error'=>'Method not allowed']);
    }
} catch (Throwable $e) {
    http_response_code(500); echo json_encode(['error'=>'Server error', 'msg'=>$e->getMessage()]);
}
