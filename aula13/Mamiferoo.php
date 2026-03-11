<?php 
require_once 'Animall.php';
class Mamiferoo extends Animall {
    protected $corPelo;
    public function emitirSom() {
        echo "<p>Som de mamífero</p>";
    }
}

?>