<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula 4 - POO - Geter, Setter e Construtor</title>
</head>
<body>
    <pre>
    <?php 
        require_once 'Caneta.php';

        $c1 = new Caneta("BIC","Azul",0.5);
        //$c1->setModelo("BIC");
        //$c1->modelo = "BIC"; //funcionou assim pois o modelo é publico. 
        //$c1->setPonta(0.5); 
        //$c1->ponta = 0.5; não pode ser asism pois como ponta é privada, só pode ser acessada via método acima, setter.
        print_r($c1);
        //print "Eu tenho uma caneta {$c1->getModelo()} de ponta {$c1->getPonta()}";
        
        $c2 = new Caneta("KKK", "Verde", 1.0);
        print_r($c2);
    ?>
    </pre>
</body>
</html>