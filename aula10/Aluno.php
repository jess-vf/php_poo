<?php 

require_once 'Pessoa_.php';

class Aluno extends Pessoa_ {
    private $matr;
    private $curso;

    public function cancelarMatr() {
        echo "Matrícula Cancelada"; 
    }
    public function getMatr() {
        return $this->matr;
    }
    public function setMatr($matr) {
        $this->matr = $matr;
    }
    public function getCurso() {
        return $this->curso;
    }
    public function setCurso($curso) {
        $this->curso = $curso;
    }
}

?>