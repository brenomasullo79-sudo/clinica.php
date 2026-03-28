<?php

namespace Luizlins\Projeto01\Infraestrutura\Repositorios;

use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Dominio\Repositorios\RepositorioPacienteInterface;
use Luizlins\Projeto01\Infraestrutura\Persistencia\FabricaConexao;
use PDO;
use PDOStatement;

class RepositorioPaciente implements RepositorioPacienteInterface {

    private PDO $conexao;

    public function __construct() {
        $this->conexao = FabricaConexao::criarConexao();
    }

    public function listar(): array {
        $sql = "SELECT * FROM pacientes";
        $stmt = $this->conexao->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function inserir(Paciente $paciente): bool {
        $stmt = $this->conexao->prepare(
            "INSERT INTO pacientes (cpf, nome, telefone, data_nascimento)
             VALUES (:cpf, :nome, :telefone, :data)"
        );

        return $stmt->execute([
            ':cpf' => $paciente->recuperarCpf(),
            ':nome' => $paciente->recuperarNome(),
            ':telefone' => json_encode($paciente->recuperarTelefone()),
            ':data' => $paciente->recuperarDataNascimento()->format('Y-m-d'),
        ]);
    }

    public function atualizar(Paciente $paciente): bool {
        return true;
    }

    public function deletar(Paciente $paciente): bool {
        return true;
    }
}