<?php

$alunos = [];

for ($i = 0; $i < 3; $i++) {
    echo "\nDigite o nome do " . ($i + 1) . "º aluno: ";
    $nome = trim(fgets(STDIN));

    $notas = [];

    for ($j = 0; $j < 3; $j++) {
        do {
            echo "Digite a " . ($j + 1) . "ª nota de $nome: ";
            $nota = floatval(trim(fgets(STDIN)));

            if ($nota < 0 || $nota > 10) {
                echo "Nota inválida! Digite uma nota entre 0 e 10.\n";
            }
        } while ($nota < 0 || $nota > 10);

        $notas[] = $nota;
    }

    $media = array_sum($notas) / count($notas);

    $alunos[$nome] = [
        "notas" => $notas,
        "media" => $media
    ];
}

$maiorNome = "";
$menorNome = "";
$maiorMedia = -1;
$menorMedia = 11;

foreach ($alunos as $nome => $dados) {
    if ($dados["media"] > $maiorMedia) {
        $maiorMedia = $dados["media"];
        $maiorNome = $nome;
    }

    if ($dados["media"] < $menorMedia) {
        $menorMedia = $dados["media"];
        $menorNome = $nome;
    }
}

echo "\n=== RESULTADO FINAL ===\n";
foreach ($alunos as $nome => $dados) {
    echo "Aluno: $nome | Média: " . number_format($dados["media"], 2) . "\n";
}

echo "\nAluno com MAIOR média: $maiorNome (" . number_format($maiorMedia, 2) . ")\n";
echo "Aluno com MENOR média: $menorNome (" . number_format($menorMedia, 2) . ")\n";
?>