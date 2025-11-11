<?php
// src/Pessoa.php
class Pessoa {
    public ?int $id;
    public string $nome;
    public string $email;

    public function __construct(?int $id, string $nome, string $email) {
        $this->id = $id;
        $this->nome = $nome;
        $this->email = $email;
    }
}
