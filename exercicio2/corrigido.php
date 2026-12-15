<?php
declare(strict_types=1);
ini_set('display_errors', '1');
error_reporting(E_ALL);

$produto = "Jus de pomme biologique";
$gtin = "03000123456789";
$pesoBruto = 1.1;
$pesoLiquido = 1.0;
$marca = "Green Orchard";
$descricao = "Pressé & <b>100% naturel</b>";
$itens = 0;
$soma = 17;
$unidades = 25;
$porPagina = 10;

echo "<pre>";
echo "Produto: " . htmlspecialchars($produto, ENT_QUOTES, 'UTF-8') . "\n";
echo "GTIN: $gtin\n";
echo "Marca: " . htmlspecialchars($marca, ENT_QUOTES, 'UTF-8') . "\n";
echo "Peso da embalagem (kg): " . ($pesoBruto - $pesoLiquido) . "\n";
echo "Letras da palavra pressé: " . mb_strlen("pressé", "UTF-8") . "\n";
echo "Soma de 5, 3 e 2: " . (5 + 3 + 2) . "\n";
echo "Páginas necessárias: " . (int) ceil($unidades / $porPagina) . "\n";
echo "Média: " . ($itens > 0 ? $soma / $itens : "sem itens para calcular") . "\n";
echo "0,1 + 0,2 é igual a 0,3? " . (abs((0.1 + 0.2) - 0.3) < 0.0001 ? "sim" : "não") . "\n";
echo "</pre>";
echo "<p>" . htmlspecialchars($descricao, ENT_QUOTES, 'UTF-8') . "</p>";