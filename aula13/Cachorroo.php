<?php 
require_once 'Lobo.php';
class Cachorroo extends Lobo {

    public function emitirSom() {
        echo "<p>Au!Au!Au!</p>";
    }

    //Já que PHP não suporta polimorfismo de sobrecarga, será feito utilizando métodos com nomes diferentes:

    function reagirFrase($frase) {
        if ($frase =="toma Comida" || $frase == "Olá") {
            echo "<p>Abanar e Latir</p>";
        } else {
            echo "<p>Rosnar</p>";
        }
    }
    function reagirHora($hora, $min) {
        if ($hora<12) {
            echo "<p>Abanar</p>";
        } else if ($hora >= 18) {
            echo "<p>Ignorar</p>";
        } else {
            echo "<p>Abanar e Latir</p>";
        }
    }
    function reagirDono($dono) {
        if ($dono) {
            echo "<p>Abanar</p>";
        } else {
            echo "<p>Rosnar e Latir</p>";
        }

    }
    function reagirIdadePeso($idade, $peso) {
        if ($idade<5) {
            if ($peso<10) {
                echo "<p>Abanar</p>";
            } else {
                echo "<p>Latir</p>";
            }
        } else {
            if ($peso<10) {
                echo "<p>Rosnar</p>";
            } else {
                echo "<p>Ignorar</p>";
            }
        }
    }
}
?>