<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>aula 12 - POO - Polimorfismo Sobreposição</title>
</head>
<body>
    <pre>
    <?php
        require_once 'Mamifero.php';
        require_once 'Reptil.php';
        require_once 'Peixe.php';
        require_once 'Ave.php';
        require_once 'Canguru.php';
        require_once 'Cachorro.php';
        require_once 'Tartaruga.php';
        require_once 'Cobra.php';
        require_once 'Arara.php';
        require_once 'Goldfish.php';

        $m = new Mamifero();
        $r = new Reptil();
        $p = new Peixe();
        $a = new Ave();
        $c = new Canguru();
        $k = new Cachorro();
        $t =new Tartaruga();

        
        $m->emitirSom();
        $c->emitirSom();
        $k->emitirSom();
        
        
       // $c->setPeso(55.30);
       // $c->setIdade(3);
       // $c->setMembros(4);
       // $c->locomover();
       // $c->alimentar();
       // $c->emitirSom();
       // $c->usarBolsa();

       // print_r($c);

       // $k->setPeso(3.94);
       // $k->setIdade(5);
       // $k->setMembros(4);
       // $k->locomover();
       // $k->alimentar();
       // $k->emitirSom();
       // $k->abanarRabo();

       // print_r($k);


       // $p->setPeso(0.35);
       // $p->setIdade(1);
       // $p->setMembros(0);
       // $p->locomover();
       // $p->alimentar();
       // $p->emitirSom();
       // $p->soltarBolha();

       // $a->setPeso(0.89);
       // $a->setIdade(2);
       // $a->setMembros(2);
       // $a->locomover();
       // $a->alimentar();
       // $a->emitirSom();
       // $a->fazerNinho();
      
      ?>  
      </pre>
</body>
</html>