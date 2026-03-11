<?php 

require_once 'Pessoa_.php';

class Funcionario extends Pessoa_ {
    private $setor;
    private $trabalhando;

    public function mudarTrabalho() {
        $this->trabalhando = ! $this->trabalhando;
    }

    public function getSetor() {
        return $this->setor;
    }
    public function setSetor($setor) {
        $this->setor = $setor;
    }
    public function getTrabalhando() {
        return $this->trabalhando;
    }
    public function setTrabalhando($trabalhando) {
        $this->trabalhando = $trabalhando;
    }
}

?>