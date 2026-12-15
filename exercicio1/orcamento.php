<?php
const DESCONTO_PERCENTUAL = 8;
const FRETE = 18.50;
const PARCELAS = 3;
const UNIDADES_POR_DUZIA = 12;
const CASAS_DECIMAIS = 2;

$cliente = 'Café & Cia';

$item1Nome  = 'Caixa de papelão 30x20';
$item1Preco = 4.90;
$item1Qtd   = 30;
$item1Peso  = 0.12;

$item2Nome  = 'Fita adesiva 48 mm';
$item2Preco = 7.35;
$item2Qtd   = 6;
$item2Peso  = 0.25;

$item3Nome  = 'Plástico-bolha (rolo)';
$item3Preco = 39.90;
$item3Qtd   = 2;
$item3Peso  = 1.80;

$item1Subtotal = $item1Preco * $item1Qtd;
$item2Subtotal = $item2Preco * $item2Qtd;
$item3Subtotal = $item3Preco * $item3Qtd;
$subtotalGeral = $item1Subtotal + $item2Subtotal + $item3Subtotal;

$valorDesconto       = $subtotalGeral * DESCONTO_PERCENTUAL / 100;
$subtotalComDesconto = $subtotalGeral - $valorDesconto;
$total               = $subtotalComDesconto + FRETE;

$qtdTotal   = $item1Qtd + $item2Qtd + $item3Qtd;
$pesoTotal  = ($item1Peso * $item1Qtd) + ($item2Peso * $item2Qtd) + ($item3Peso * $item3Qtd);
$precoMedio = $subtotalGeral / $qtdTotal;

$item1Duzias = intdiv($item1Qtd, UNIDADES_POR_DUZIA);
$item1Soltas = $item1Qtd % UNIDADES_POR_DUZIA;

$totalCentavos           = (int) round($total * 100);
$parcelaBaseCentavos     = intdiv($totalCentavos, PARCELAS);
$restoCentavos           = $totalCentavos % PARCELAS;
$primeiraParcelaCentavos = $parcelaBaseCentavos + $restoCentavos;

$demaisParcelasQtd    = PARCELAS - 1;
$somaParcelasCentavos = $primeiraParcelaCentavos + ($parcelaBaseCentavos * $demaisParcelasQtd);
$conferencia          = ($somaParcelasCentavos === $totalCentavos);

$clienteSeguro = htmlspecialchars($cliente, ENT_QUOTES, 'UTF-8');
$pesoFormatado = number_format($pesoTotal, 1, ',', '.');
$qtdParcelas   = PARCELAS;

$resumoTexto = <<<TEXTO
Pedido de {$clienteSeguro} com {$qtdTotal} itens, pesando {$pesoFormatado} kg, em {$qtdParcelas} parcelas.
TEXTO;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orçamento — <?= $clienteSeguro ?></title>
</head>
<body>
    <h1>Orçamento de Pedido</h1>
    <p><strong>Cliente:</strong> <?= $clienteSeguro ?></p>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Preço unitário</th>
                <th>Quantidade</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= htmlspecialchars($item1Nome, ENT_QUOTES, 'UTF-8') ?></td>
                <td>R$ <?= number_format($item1Preco, CASAS_DECIMAIS, ',', '.') ?></td>
                <td><?= $item1Qtd ?></td>
                <td>R$ <?= number_format($item1Subtotal, CASAS_DECIMAIS, ',', '.') ?></td>
            </tr>
            <tr>
                <td><?= htmlspecialchars($item2Nome, ENT_QUOTES, 'UTF-8') ?></td>
                <td>R$ <?= number_format($item2Preco, CASAS_DECIMAIS, ',', '.') ?></td>
                <td><?= $item2Qtd ?></td>
                <td>R$ <?= number_format($item2Subtotal, CASAS_DECIMAIS, ',', '.') ?></td>
            </tr>
            <tr>
                <td><?= htmlspecialchars($item3Nome, ENT_QUOTES, 'UTF-8') ?></td>
                <td>R$ <?= number_format($item3Preco, CASAS_DECIMAIS, ',', '.') ?></td>
                <td><?= $item3Qtd ?></td>
                <td>R$ <?= number_format($item3Subtotal, CASAS_DECIMAIS, ',', '.') ?></td>
            </tr>
        </tbody>
    </table>

    <h2>Resumo</h2>
    <p>Subtotal geral: R$ <?= number_format($subtotalGeral, CASAS_DECIMAIS, ',', '.') ?></p>
    <p>Desconto (<?= DESCONTO_PERCENTUAL ?>%): R$ <?= number_format($valorDesconto, CASAS_DECIMAIS, ',', '.') ?></p>
    <p>Subtotal com desconto: R$ <?= number_format($subtotalComDesconto, CASAS_DECIMAIS, ',', '.') ?></p>
    <p>Frete: R$ <?= number_format($freteFormatado = FRETE, CASAS_DECIMAIS, ',', '.') ?></p>
    <p>Total: R$ <?= number_format($total, CASAS_DECIMAIS, ',', '.') ?></p>
    <p>Quantidade total de itens: <?= $qtdTotal ?></p>
    <p>Peso total: <?= $pesoFormatado ?> kg</p>
    <p>Preço médio por item: R$ <?= number_format($precoMedio, CASAS_DECIMAIS, ',', '.') ?></p>
    <p>Item 1 em dúzias: <?= $item1Duzias ?> dúzias completas e <?= $item1Soltas ?> soltas</p>

    <h2>Parcelamento em centavos</h2>
    <p>Total em centavos: <?= $totalCentavos ?></p>
    <p>Parcela base: <?= $parcelaBaseCentavos ?> centavos · Resto: <?= $restoCentavos ?></p>
    <p>1ª parcela: R$ <?= number_format($primeiraParcelaCentavos / 100, CASAS_DECIMAIS, ',', '.') ?></p>
    <p>Demais <?= htmlspecialchars((string) $demaisParcelasQtd, ENT_QUOTES, 'UTF-8') ?> parcelas: R$ <?= number_format($parcelaBaseCentavos / 100, CASAS_DECIMAIS, ',', '.') ?> cada</p>

    <pre><?php var_dump($conferencia); ?></pre>

    <p><?= htmlspecialchars($resumoTexto, ENT_QUOTES, 'UTF-8') ?></p>

    <h2>Laboratório de números</h2>
    <pre><?php
    var_dump(4.90 * 30);
    var_dump(0.1 + 0.2 == 0.3);
    var_dump((int) (19.99 * 100));
    var_dump((int) round(19.99 * 100));
    var_dump((int) (267.728 * 100), (int) round(267.728 * 100));
    var_dump(intdiv(26773, 3), 26773 % 3);
    var_dump(10 / 4, 10 / 5, 10 % 4);
    ?></pre>
</body>
</html>