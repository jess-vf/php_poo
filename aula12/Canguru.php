<?php 
require_once 'Mamifero.php';
Class Canguru extends Mamifero {
    public function usarBolsa() {
        echo "<p>Usando bolsa</p>";
    }
    public function locomover() {
        echo "<p>Saltando</p>";
    }
    public function emitirSom() {
        echo "<p>Som de mamífero</p>";
    }
}
?>