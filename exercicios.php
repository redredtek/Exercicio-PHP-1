<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados dos Exercícios de PHP</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            background-color: #f8f9fa;
            color: #212529;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            overflow: hidden; /* Para conter o box-shadow */
        }
        h1 {
            background-color: #007bff;
            color: white;
            padding: 20px;
            margin: 0;
            text-align: center;
        }
        .exercicio {
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
        }
        .exercicio:last-child {
            border-bottom: none;
        }
        .exercicio h3 {
            margin-top: 0;
            color: #0056b3;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }
        .resultado {
            background-color: #e9f5ff;
            border: 1px solid #b3d7ff;
            padding: 10px 15px;
            border-radius: 4px;
            margin-top: 10px;
        }
        .resultado strong {
            color: #004a99;
        }
        code {
            background-color: #e8e8e8;
            padding: 2px 5px;
            border-radius: 3px;
        }
        ul, ol {
            padding-left: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Resultados dos Exercícios de PHP</h1>

        
        <?php
        // Exercicios de Soma, Media, Metros para Centímetros, e Aréa de retangulo
        //
        $num1 = 10;
        $num2 = 5;
        $num3 = 20;
        $soma = $num1 + $num2;
        $media = ($soma + $num3) / 3;
        $metros = 5;
        $centimetros = $metros * 100;
        $base = 10;
        $altura = 5;
        $area = $base * $altura;
        echo "<div class='exercicio'>";
        echo "<h3>Exercício 1: Soma</h3>";
        echo "<p>Números: $num1 e $num2</p>";
        echo "<p>Resultado: $soma</p>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>Exercício 2: Média</h3>";
        echo "<p>Números: $num1, $num2 e $num3</p>";
        echo "<p>Resultado: $media</p>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>Exercício 3: Metros para Centímetros</h3>";
        echo "<p>Valor: $metros metros</p>";
        echo "<p>Resultado: $centimetros cm</p>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>Exercício 4: Área de Retângulo</h3>";
        echo "<p>Base: $base m, Altura: $altura m</p>";
        echo "<p>Resultado: $area m²</p>";
        echo "</div>";
        // Exercicios p2 //
        $newnum1 = 1;
        $newnum2 = -1;
        $idade = 20;
        $nota = 7.5;
        $newnum3 = 0;
        $newnum4 = 2;
        if ($newnum1 > 0) {
            $result1 = "O número $newnum1 é positivo.";
        } else {
            $result1 = "O número $newnum1 é negativo.";
        }
        if ($newnum2 > 0) {
            $result2 = "O número $newnum2 é positivo.";
        } else {
            $result2 = "O número $newnum2 é negativo.";
        }
        if ($idade >= 18) {
            $resultMaior = "A pessoa é maior de idade.";
        } else {
            $resultMenor = "A pessoa é menor de idade.";
        }
        if ($nota >= 7) {
            $resultNota = "Aprovado";
        } else {
            $resultNota = "Reprovado";
        }
        if ($newnum3 > $newnum4) {
            $result3 = "O número $newnum3 é maior que $newnum4.";
        } elseif ($newnum3 < $newnum4) {
            $result3 = "O número $newnum3 é menor que $newnum4.";
        } else {
            $result3 = "Os números $newnum3 e $newnum4 são iguais.";
        }
        echo "<div class='exercicio'>";
        echo "<h3>Exercício 5: Verificação de Números</h3>";
        echo "<p>numeros: $newnum1 e $newnum2</p>";
        echo "<p>$result1</p>";
        echo "<p>$result2</p>";
        echo "</div>";
        echo "<div class='exercicio'>"; 
        echo "<h3>Exercício 6: Verificação de Idade</h3>";
        echo "<p>Idade: $idade anos</p>";
        echo "<p>$resultMaior</p>"; 
        echo "</div>";
        echo "<div class='exercicio'>";
        echo "<h3>Exercício 7: Verificação de Nota</h3>";
        echo "<p>Nota: $nota</p>";
        echo "<p>$resultNota</p>";
        echo "</div>";
        echo "<div class='exercicio'>";
        echo "<h3>Exercício 8: Comparação de Números</h3>";
        echo "<p>Números: $newnum3 e $newnum4</p>";
        echo "<p>$result3</p>";
        // execicios de Switch case: Dia de semana, vogal ou consoante com strtlower, e status de pedido//
        $dia1 = 3;
        $dia2 = 6;
        $letra1 = 'a';
        $letra2 = 'b';
        $status = 'enviado';
        $status2 = 'h';

        switch ($dia1) {
            case 1: $resultDia1 = "Domingo"; break;
            case 2: $resultDia1 = "Segunda-feira"; break;
            case 3: $resultDia1 = "Terça-feira";    break;
            case 4:
                $resultDia1 = "Quarta-feira";
                break;
            case 5:
                $resultDia1 = "Quinta-feira";
                break;
            case 6:
                $resultDia1 = "Sexta-feira";
                break;
            case 7:
                $resultDia1 = "Sábado";
                break;
            default:
                $resultDia1 = "Número inválido para dia da semana.";
        }
        switch ($dia2) {
            case 1:
                $resultDia2 = "Domingo";
                break;
            case 2:
                $resultDia2 = "Segunda-feira";
                break;
            case 3:
                $resultDia2 = "Terça-feira";
                break;
            case 4:
                $resultDia2 = "Quarta-feira";
                break;
            case 5:
                $resultDia2 = "Quinta-feira";
                break;
            case 6:
                $resultDia2 = "Sexta-feira";
                break;
            case 7:
                $resultDia2 = "Sábado";
                break;
            default:
                $resultDia2 = "Número inválido para dia da semana.";
        }
        switch (strtolower($letra1)) {
            case 'a':
            case 'e':
            case 'i':
            case 'o':
            case 'u':
                $resultLetra1 = "A letra '$letra1' é uma vogal.";
                break;
            default:
                $resultLetra1 = "A letra '$letra1' é uma consoante.";
        }
        switch (strtolower($letra2)) {
            case 'a':
            case 'e':
            case 'i':
            case 'o':
            case 'u':
                $resultLetra2 = "A letra '$letra2' é uma vogal.";
                break;
            default:
                $resultLetra2 = "A letra '$letra2' é uma consoante.";
        }
        switch ($status) {
            case 'enviado':
                $resultStatus = "O pedido está enviado.";
                break;
            case 'em_preparacao':
                $resultStatus = "O pedido está sendo processado.";
                break;
            case 'concluido':
                $resultStatus = "O pedido foi concluído.";
                break;
            case 'aguardando':
                $resultStatus = "O pedido está aguardando pagamento.";
                break;
            default:
                $resultStatus = "Status do pedido inválido.";
        }
        switch ($status2) {
            case 'enviado':
                $resultStatus2 = "O pedido está enviado.";
                break;
            case 'em_preparacao':
                $resultStatus2= "O pedido está sendo processado.";
                break;
            case 'concluido':
                $resultStatus2 = "O pedido foi concluído.";
                break;
            case 'aguardando':
                $resultStatus2 = "O pedido está aguardando pagamento.";
                break;
            default:
                $resultStatus2 = "Status do pedido inválido.";
        }   
        echo "</div>";
        echo "<div class='exercicio'>";
        echo "<h3>Exercício 9: Dia da Semana</h3>";
        echo "<p>Números: $dia1 e $dia2</p>";
        echo "<p>$resultDia1</p>";
        echo "<p>$resultDia2</p>";
        echo "</div>";
        echo "<div class='exercicio'>";
        echo "<h3>Exercício 10: Vogal ou Consoante</h3>";
        echo "<p>Letras: '$letra1' e '$letra2'</p>";
        echo "<p>$resultLetra1</p>";
        echo "<p>$resultLetra2</p>";
        echo "</div>";
        echo "<div class='exercicio'>";
        echo "<h3>Exercício 11: Status do Pedido</h3>";
        echo "<p>Status: '$status' e '$status2'</p>";
        echo "<p>$resultStatus</p>";
        echo "<p>$resultStatus2</p>";   
        echo "</div>";
        // exercicios laços de repetição For: contagem 1 a 10, pares de 1 a 20, tabuada de x ate 10.//
        $numero = 5;
        echo "<div class='exercicio'>";
        echo "<h3>Exercício 12: Contagem de 1 a 10</h3>";
        for ($i = 1; $i <= 10; $i++) {
            echo "<p>$i</p>";
        }
        echo "</div>";
        echo "<div class='exercicio'>";
        echo "<h3>Exercício 13: Números Pares de 1 a 20</h3>";
        for ($i = 1; $i <= 20; $i++) {
            if ($i % 2 == 0) {
                echo "<p>$i</p>";
            }
        } 
        echo "</div>";
        echo "<div class='exercicio'>";
        echo "<h3>Exercício 14: Tabuada de $numero</h3>";
        for ($i = 1; $i <= 10; $i++) {
            echo "<p>$numero x $i = " . ($numero * $i) . "</p>";
        }
        echo "</div>";
        // Laços de repetição while: contagem regresiva e dez, soma de numeros até 100//
        $contador = 10;
        echo "<div class='exercicio'>";
        echo "<h3>Exercício 15: Contagem Regressiva de 10 a 1</h3>";
        while ($contador >= 1) {
            echo "<p>$contador</p>";
            $contador--;
        }
        echo "</div>";
        echo "<div class='exercicio'>";
        echo "<h3>Exercício 16: Soma de Números até 100</h3>";
        $soma = 0;
        $i = 1;
        while ($i <= 100) {
            $soma += $i;
            $i++;
        }
        echo "<p>A soma dos números de 1 a 100 é: $soma</p>";
        echo "</div>";
        // Do while + random: loteria até da 5//
        echo "<div class='exercicio'>";
        echo "<h3>Exercício 17: Loteria (Números Aleatórios de 1 a 5)</h3>";
        $numeroSorteado = 0;
        do {
            $numeroSorteado = rand(1, 5);
            echo "<p>Número sorteado: $numeroSorteado</p>";
        } while ($numeroSorteado != 5); 

        // Exercicios de Arrays: array de frutas usando foreach e li, soma de array, array de dados de aluno.//
            $frutas = ["Maçã", "Banana", "Laranja", "Uva", "Abacaxi"];
        echo "<div class='exercicio'>";
        echo "<h3>Exercício 18: Array de Frutas</h3>";
        echo "<ul>";
        foreach ($frutas as $fruta) {
            echo "<li>$fruta</li>";
        }
        echo "</ul>";
        echo "</div>";
        $numeros = [1, 2, 3, 4, 5];
        $soma = 0;
        foreach ($numeros as $numero) {
            $soma += $numero;
        }
        echo "<div class='exercicio'>";
        echo "<h3>Exercício 19: Soma de um Array</h3>";
        echo "Numeros: " . implode(", ", $numeros) . "<br>";
        echo "<p>A soma dos números é: $soma</p>";
        echo "</div>";

        $aluno = [
            "nome" => "Arthur Vargas",
            "idade" => 17,
            "curso" => "Tecnico de TI",
            "notashipoteticas" => [10, 9.0, 4.5]
        ];
        echo "<div class='exercicio'>";
        echo "<h3>Exercício 20: Array Associativo de Aluno</h3>";
        echo "<p><strong>Nome:</strong> " . $aluno["nome"] . "</p>";
        echo "<p><strong>Idade:</strong> " . $aluno["idade"] . "</p>";
        echo "<p><strong>Curso:</strong> " . $aluno["curso"] . "</p>";
        echo "<p><strong>Notas Hipotéticas:</strong> " . implode(", ", $aluno["notashipoteticas"]) . "</p>";
        echo "</div>";

        ?>
    </div>      
</body>
</html>
