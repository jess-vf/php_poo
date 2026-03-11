<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula 6 - POO - Encapsulamento</title>
</head>
<body>
    <h1>Projeto Controle Remoto</h1>
    <pre>
    <?php 
        error_reporting(E_ALL);
        ini_set("display_errors", 1); //para aparecer o erro 

        require_once 'ControleRemoto.php';
        $c = new ControleRemoto();
        $c->ligar();
        $c->maisVolume();
        $c->abrirMenu();
        
    ?>
    </pre>
</body>
</html>