<?php 
require_once 'Alunos.php';

class Bolsista extends Alunos {
    private $bolsa;

    public function renovarBolsa() {
        echo "<p>Bolsa renovada</p>";
    }
    public function pagarMensalidade() {
        echo "<p>$this->nome é bolsista! Então paga com desconto de $this->bolsa%</p>";
    }

    function getBolsa() {
        return $this->bolsa;
    }
    function setBolsa($bolsa) {
        $this->bolsa = $bolsa;
    }
}
?>