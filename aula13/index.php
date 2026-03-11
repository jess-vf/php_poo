<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula 13 - POO - Polimorfismo Sobrecarga</title>
</head>
<body>
    
    <?php 
    error_reporting(E_ALL);
    ini_set('display_erros', 1);

    require_once 'Mamiferoo.php';
    require_once 'Lobo.php';
    require_once 'Cachorroo.php';

    $c = new Cachorroo();
   
    $c->reagirFrase("Olá");
    $c->reagirFrase("Vai Apanhar!");

    $c->reagirHora(11,45);
    $c->reagirHora(21,00);

    $c->reagirDono(true);
    $c->reagirDono(false);

    $c->reagirIdadePeso(2, 12.5);
    $c->reagirIdadePeso(17, 4.5);
    ?>
</body>
</html>