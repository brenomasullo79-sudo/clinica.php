<?php

namespace Luizlins\Projeto01\Dominio\Modulos;

use DateTimeImmutable;

class Paciente {

    function __construct(
        private string $cpf,
        private string $nome,
        private array $telefone,
        private DateTimeImmutable $dataNascimento
    ) {

        if (!$this->validarCpf($cpf)) {
            throw new Exception("CPF inválido");
        }
    }

    private function validarCpf(string $cpf): bool {
        $cpf = preg_replace('/\D/', '', $cpf);

        if (strlen($cpf) != 11) {
            return false;
        }

        return true;
    }

    public function recuperarCpf(): string {
        return $this->cpf;
    }

    public function recuperarNome(): string {
        return strtoupper($this->nome);
    }

    public function recuperarTelefone(): array {
        return $this->telefone;
    }

    public function recuperarDataNascimento(): DateTimeImmutable {
        return $this->dataNascimento;
    }
}