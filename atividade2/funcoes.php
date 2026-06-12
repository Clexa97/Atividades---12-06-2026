<?php
function calcularMedia(float $nota1, float $nota2, float $nota3, float $nota4): float
{
    return ($nota1 + $nota2 + $nota3 + $nota4) / 4;
}

function definirSituacao(float $media): string
{
    if ($media >= 7) {
        return 'Aprovado';
    }

    if ($media >= 5) {
        return 'Recuperacao';
    }

    return 'Reprovado';
}

function limparTexto(string $texto): string
{
    return htmlspecialchars(trim($texto), ENT_QUOTES, 'UTF-8');
}
?>
