<?php
// src/PessoaRepository.php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Pessoa.php';

class PessoaRepository {
    protected PDO $pdo;
    public function __construct() {
        $this->pdo = getPDO();
    }

    public function all(): array {
        $stmt = $this->pdo->query("SELECT id, nome, email FROM pessoas ORDER BY id DESC");
        $rows = $stmt->fetchAll();
        return array_map(fn($r) => new Pessoa((int)$r['id'], $r['nome'], $r['email']), $rows);
    }

    public function find(int $id): ?Pessoa {
        $stmt = $this->pdo->prepare("SELECT id, nome, email FROM pessoas WHERE id = ?");
        $stmt->execute([$id]);
        $r = $stmt->fetch();
        return $r ? new Pessoa((int)$r['id'], $r['nome'], $r['email']) : null;
    }

    public function create(Pessoa $p): int {
        $stmt = $this->pdo->prepare("INSERT INTO pessoas (nome, email) VALUES (?, ?)");
        $stmt->execute([$p->nome, $p->email]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(Pessoa $p): bool {
        $stmt = $this->pdo->prepare("UPDATE pessoas SET nome = ?, email = ? WHERE id = ?");
        return $stmt->execute([$p->nome, $p->email, $p->id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM pessoas WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
