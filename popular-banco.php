<?php

require_once "vendor/autoload.php";

use Luizlins\Projeto01\Dominio\Modulos\Medico;
use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioMedico;

$repositorio = new RepositorioMedico();

$medicos = [
    new Medico(null, "CRM/PI 1001", "João Silva", "Cardiologista"),
    new Medico(null, "CRM/PI 1002", "Maria Souza", "Dermatologista"),
    new Medico(null, "CRM/PI 1003", "Carlos Lima", "Ortopedista"),
    new Medico(null, "CRM/PI 1004", "Ana Costa", "Pediatra"),
];

foreach ($medicos as $medico) {
    $sucesso = $repositorio->inserir($medico);

    if ($sucesso) {
        echo "Inserido: " . $medico->recuperarNome() . PHP_EOL;
    } else {
        echo "Erro ao inserir: " . $medico->recuperarNome() . PHP_EOL;
    }
}