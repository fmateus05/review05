<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
    //Declaração de array formato 1
    $numeros = [10, 20, 30, 40]; //Array com 4 valores
    print_r($numeros);
    echo "<br> <br>";
    echo "O numero acessado foi \$numeros[0]: " . $numeros[0];
    echo "<br> <br>";

    //Declaração de array formato 2
    $aluno = [
        "nome" => "Ana",
        "Idade" => 20,
        "Curso" => "Sistemas de informação"
    ];
    print_r($aluno);
    echo "<br> <br>";
    echo "O valor acessado foi \$aluno[\"nome\"]: " . $aluno["nome"]; //Saida: Ana (acessando o valor pela chave)
?>

<?php
    //Funções de arrays
    $dados1 = ["nome" => "josé", "idade" => 28];

    $dados2 = ["naturalidade" => "Fortaleza" ];

    echo "<br> <br>";
    $dadosCompletos = $dados1 + $dados2;
    print_r($dadosCompletos);
//A ordem faz a diferença
    echo "<br> <br>";
    $dadosCompletos = $dados2 + $dados1;
    print_r($dadosCompletos);

    echo "<br> <br>";
    $dados2["endereço"] = "Rua A";
    $dadosCompletos = $dados1 + $dados2;

    echo "<br> <br>";
    echo count($dadosCompletos); //Quantos elementos

    echo "<br> <br>";
    $impares = [1, 3, 5, 7, 9];
    $pares = [0, 2, 4, 6, 8];

    echo "Soma simples: \$decimais = \$pares + \$impares: ";
    $decimais = $pares + $impares;
    print_r($decimais); 

    echo "<br> <br>";
    echo "Soma simples: \$decimais = \$impares + \$pares: ";
    $decimais = $impares + $pares;
    print_r($decimais);

    echo "<br> <br>";
    echo "Merge dos arrays: ";
    $decimais = array_merge($pares, $impares);
    print_r($decimais);

    echo "<br> <br>";
    echo "Merge dos arrays: 2 ";
    $decimais = array_merge($impares, $pares);
    print_r($decimais);

    echo "<br> <br>";
    echo "Ordenação do array: ";
    sort($decimais);
    print_r($decimais);

    echo "<br> <br>";

    echo "Retirar elemento";
    unset($decimais[3]);
    print_r($decimais);

    echo "<br> <br>";

    echo "Adicionar um elemento";
    $decimais[] = 10;
    print_r($decimais);
?>
</body>
</html>