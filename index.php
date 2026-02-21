<?php
// =========================================================================
// AULA 03 - MANIPULAÇÃO DE VARIÁVEIS, NÚMEROS E STRINGS
// Preencha as variáveis abaixo usando as funções ensinadas no livro.
// =========================================================================

// 1. FUNÇÕES PARA TRATAR VARIÁVEIS E CASTING
$dadoBruto = "150.50"; 
// TODO: Converta a variável $dadoBruto para float (cast)
$preco = (float) $dadoBruto;

$testeArray = ["PHP", "JavaScript", "HTML"];
// TODO: Use a função is_array() para verificar se $testeArray é um array. 
$eUmArray = is_array ($preco);


// 2. MATEMÁTICA E INCREMENTOS
$idade = 17;
// TODO: Use o incremento curto (++) para somar 1 à idade.
// Digite o código abaixo:
$idade++;

$valorDecimal = 25.33;
// TODO: Use a função ceil() para arredondar o valor acima para cima.
$valorArredondado = ceil ($valorDecimal);

// TODO: Use a função rand() para gerar um número aleatório entre 1 e 100.
$numeroSorte = rand (1, 100);


// 3. LIDANDO COM STRINGS
$textoSujo = "   joão DA SILVA   ";
// TODO: Use trim() para remover os espaços vazios do início e do fim de $textoSujo.
$textoLimpo = trim ($textoSujo);

// TODO: Use strtolower() para deixar tudo minúsculo e depois ucwords() para deixar as primeiras letras maiúsculas.
$nomeFormatado = ucwords(strtolower($textoLimpo));

$frase = "Eu gosto de Java";
// TODO: Use str_replace() para trocar a palavra 'Java' por 'PHP' na variável $frase.
$fraseCorrigida = str_replace ('Java', 'php', $frase);

$listaCompras = "Arroz,Feijão,Batata,Carne";
// TODO: Use explode() para quebrar essa string usando a vírgula (',') como separador e transformar num Array.
$arrayCompras = explode(',', $listaCompras);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Laboratório PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light p-5">
    <div class="container">
        <h1 class="text-info border-bottom border-info pb-2 mb-4">🧪 Laboratório de Dados - Aula 03</h1>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card bg-secondary text-white h-100">
                    <div class="card-header bg-dark">1. Tipos e Casts</div>
                    <div class="card-body">
                        <p><strong>Valor String original:</strong> "150.50"</p>
                        <p><strong>Convertido p/ Float:</strong> R$ <?= number_format((float)$preco, 2, ',', '.') ?></p>
                        <p><strong>É um Array?</strong> <?= $eUmArray ? 'Sim, é um array!' : 'Não' ?></p>
                        <p><strong>Usando var_dump() no array:</strong></p>
                        <pre class="bg-dark text-light p-2 rounded"><?php var_dump($testeArray); ?></pre>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card bg-secondary text-white h-100">
                    <div class="card-header bg-dark">2. Matemática</div>
                    <div class="card-body">
                        <p><strong>Idade Incrementada:</strong> <?= $idade ?> anos</p>
                        <p><strong>Arredondamento (ceil):</strong> <?= $valorArredondado ?></p>
                        <p><strong>Número da Sorte (rand):</strong> <span class="badge bg-warning text-dark fs-5"><?= $numeroSorte ?></span></p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card bg-secondary text-white h-100">
                    <div class="card-header bg-dark">3. Tratamento de Strings</div>
                    <div class="card-body">
                        <p><strong>Nome Formatado:</strong> <?= $nomeFormatado ?></p>
                        <p><strong>Frase Corrigida:</strong> <?= $fraseCorrigida ?></p>
                        <p><strong>Lista Explodida (Item 1):</strong> <?= $arrayCompras[0] ?? 'Vazio' ?></p>
                        <p><strong>Lista Explodida (Item 2):</strong> <?= $arrayCompras[1] ?? 'Vazio' ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>