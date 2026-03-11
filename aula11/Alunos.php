<?php 
require_once 'Pessoas.php';

class Alunos extends Pessoas {
    private $matricula;
    private $curso;

    public function pagarMensalidade() {
        echo "<p>Pagando mensalidade do aluno <strong>$this->nome </strong></p>"; //como está em Pessoas como protegido, pode acessar o atributo diretamente. 
    }
    function getMatricula() {
        return $this->matricula;
    }
    function setMatricula($matricula) {
        $this->matricula = $matricula;
    }
    function getCurso() {
        return $this->curso;
    }
    function setCurso($curso) {
        $this->curso = $curso;
    }
}
?>