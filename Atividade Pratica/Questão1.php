<?php

echo "Digite o nome do aluno: ";
$nome = trim(fgets(STDIN));

$notas = [];

for ($i = 0; $i < 3; $i++) {
    do {
        echo "Digite a " . ($i + 1) . "ª nota: ";
        $nota = floatval(trim(fgets(STDIN)));

        if ($nota < 0 || $nota > 10) {
            echo "Nota inválida! Digite uma nota entre 0 e 10.\n";
        }
    } while ($nota < 0 || $nota > 10);

    $notas[] = $nota;
}

$media = array_sum($notas) / count($notas);

echo "\n=== RESULTADO ===\n";
echo "Aluno: $nome\n";
echo "Notas: " . implode(", ", $notas) . "\n";
echo "Média: " . number_format($media, 2) . "\n";

if ($media >= 7) {
    echo "Situação: Aprovado\n";
} elseif ($media >= 5) {
    echo "Situação: Recuperação\n";
} else {
    echo "Situação: Reprovado\n";
}
?>