<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula 11 - POO - Herança </title>
</head>
<body>
    <pre>
    <?php 
error_reporting(E_ALL);
ini_set("display_errors", 1);

    require_once 'Pessoas.php';
    require_once 'Visitante.php';
    require_once 'Alunos.php';
    require_once 'Bolsista.php';
    
    
    //$v1 = new Visitante();
    //$v1->setNome("Juvenal");
    //$v1->setIdade(33);
    //$v1->setSexo("M");

    $a1 = new Alunos();
    $a1->setNome("Pedro");
    $a1->setMatricula(1111);
    $a1->setIdade(20);
    $a1->setSexo("M");
    $a1->setCurso("Informática");
    $a1->pagarMensalidade();

    print_r($a1);

    $b1 = new Bolsista();
    $b1->setMatricula(1112);
    $b1->setNome("Jubileu");
    $b1->setBolsa(12.5);
    $b1->setCurso("Administração");
    $b1->setIdade(21);
    $b1->setSexo("M");
    $b1->pagarMensalidade();

    print_r($b1);

    //print_r($v1);
    
    
    
    ?>
    </pre>
</body>
</html>