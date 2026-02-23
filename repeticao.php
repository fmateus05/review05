<div class="Titulo">Laço for </div>

<?php
for($cont = 1; $cont <= 5; $cont++){
    echo "$cont <br>";
}

echo "<br>";

for($cont = 1; $cont <= 10; $cont++){
    echo $cont * 3 . "<br>";
}

echo "<br>";

?>
<div class="Titulo">Foreach </div>
<?php
echo"<br>";
$array = [
    'Domingo',
    'Segunda',
    'Terça',
    'Quarta',
    'Quinta',
    'Sexta',
    'Sábado'
];
foreach ($array as $valor) {
    echo "$valor <br>";
}
?>

<?php
class Pessoa{
    public $nome;
    public $idade;

    public function apresentar(){
        return "Olá, meu nome é $this ->nome e tenho $this ->idade anos.";
    }
}

