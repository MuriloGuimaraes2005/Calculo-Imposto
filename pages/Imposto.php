<?php
$contribuinte = filter_input(INPUT_POST,"NOME", FILTER_UNSAFE_RAW);
$renda = filter_input(INPUT_GET,"renda", FILTER_VALIDATE_FLOAT);


if ($renda==false ) {
    $mensagem = "ERRO: Valores invalidos!!!";
 } else{
$imposto = $renda * 0.0775;
$mensagem = "<p> NOME =>" . $_GET["NOME"] . "</p>" . 
             "<p> renda =>" . $_GET["renda"] . "</p>" .
             "O Imposto é " . $imposto;
}
 




?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculo imposto</title>
    <link rel="stylesheet" href="./../css/style.css">

</head>

<body>
 
    <div id="resultado">
        <h1>imposto de renda</h1>
        <?= $mensagem ?>
    </div>
</body>

</html>