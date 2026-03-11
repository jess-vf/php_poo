<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula 3 - POO - Visibilidade</title>
</head>
<body>
    <?php 
    error_reporting(E_ALL);
    ini_set("display_errors", 1); //para aparecer o erro 
        
        echo "<pre>";
        require_once 'caneta.php';
        $c1 = new Caneta;
        $c1->modelo = "BIC Cristal";
        $c1->cor = "Azul";
        //$c1->ponta = 0.5; não é possível alterar atributos privados e protegidos.
        //$c1->carga = 99;
        //$c1->tampada = true;
        
        $c1->rabiscar();
        $c1->tampar();

        print_r($c1);
    ?>
</body>
</html>