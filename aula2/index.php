<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula 2 - POO - Criando classes e objetos</title>
</head>
<body>
    <?php 
    error_reporting(E_ALL);
    ini_set("display_errors", 1); //para aparecer o erro 
        
        require_once 'Caneta.php';
        $c1 = new Caneta;
        $c1->cor = "Azul";
        $c1->ponta = 0.5;
        $c1->tampada = false;
        $c1->destampar();
        
        echo "<pre>";
        print_r($c1);
        //ou var_dump($c1); 

        echo "<pre>";
        $c2 = new Caneta;
        $c2->cor = "Verde";
        $c2->carga = 50;
        $c2->tampar();
        print_r($c2);
    ?>
</body>
</html>