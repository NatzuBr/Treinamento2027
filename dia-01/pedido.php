<?php
declare(strict_types=1);

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function formatarCentavos(int $centavos): string
{
    return 'R$ ' . number_format($centavos / 100, 2, ',', '.');
}

function calcularDescontoCentavos(int $subtotalCentavos): array
{
    if ($subtotalCentavos >= 100000) {
        return [
            'percentual' => 10,
            'valor' => intdiv($subtotalCentavos * 10, 100),
        ];
    }

    if ($subtotalCentavos >= 50000) {
        return [
            'percentual' => 5,
            'valor' => intdiv($subtotalCentavos * 5, 100),
        ];
    }

    return [
        'percentual' => 0,
        'valor' => 0,
    ];
}

function processarPedido(string $titulo, array $itens, int $freteCentavos = 2500): array
{
    $subtotalCentavos = 0;
    $linhas = [];

    foreach ($itens as $item) {
        $totalItemCentavos = $item['preco_centavos'] * $item['qtd'];
        $subtotalCentavos += $totalItemCentavos;

        $linhas[] = [
            'nome' => $item['nome'],
            'qtd' => $item['qtd'],
            'preco_centavos' => $item['preco_centavos'],
            'total_centavos' => $totalItemCentavos,
        ];
    }

    $desconto = calcularDescontoCentavos($subtotalCentavos);
    $totalCentavos = $subtotalCentavos - $desconto['valor'] + $freteCentavos;

    return [
        'titulo' => $titulo,
        'linhas' => $linhas,
        'subtotal_centavos' => $subtotalCentavos,
        'desconto_percentual' => $desconto['percentual'],
        'desconto_centavos' => $desconto['valor'],
        'frete_centavos' => $freteCentavos,
        'total_centavos' => $totalCentavos,
    ];
}

$pedidosDados = [
    [
        'titulo' => 'Pedido A',
        'itens' => [
            ['nome' => 'Teclado mecânico', 'preco_centavos' => 18990, 'qtd' => 2],
            ['nome' => 'Mouse',            'preco_centavos' => 7990,  'qtd' => 1],
            ['nome' => 'Monitor',          'preco_centavos' => 89900, 'qtd' => 1],
        ],
    ],
    [
        'titulo' => 'Pedido B',
        'itens' => [
            ['nome' => 'Headset USB',      'preco_centavos' => 24900, 'qtd' => 1],
            ['nome' => 'Webcam Full HD',   'preco_centavos' => 31050, 'qtd' => 1],
        ],
    ],
    [
        'titulo' => 'Pedido C',
        'itens' => [
            ['nome' => 'Cabo HDMI',        'preco_centavos' => 4500,  'qtd' => 2],
            ['nome' => 'Hub USB',          'preco_centavos' => 12000, 'qtd' => 1],
        ],
    ],
    [
        'titulo' => 'Limite 1 (R$ 499,99)',
        'itens' => [
            ['nome' => 'Item limite 1',    'preco_centavos' => 49999, 'qtd' => 1],
        ],
    ],
    [
        'titulo' => 'Limite 2 (R$ 500,00)',
        'itens' => [
            ['nome' => 'Item limite 2',    'preco_centavos' => 50000, 'qtd' => 1],
        ],
    ],
    [
        'titulo' => 'Limite 3 (R$ 999,99)',
        'itens' => [
            ['nome' => 'Item limite 3',    'preco_centavos' => 99999, 'qtd' => 1],
        ],
    ],
    [
        'titulo' => 'Limite 4 (R$ 1.000,00)',
        'itens' => [
            ['nome' => 'Item limite 4',    'preco_centavos' => 100000, 'qtd' => 1],
        ],
    ],
];

$pedidosProcessados = [];
foreach ($pedidosDados as $dados) {
    $pedidosProcessados[] = processarPedido($dados['titulo'], $dados['itens'], 2500);
}

foreach ($pedidosProcessados as $pedido) {
    echo $pedido['titulo'] . "\n";

    foreach ($pedido['linhas'] as $linha) {
        echo $linha['nome'] . ' '
            . $linha['qtd'] . ' x '
            . formatarCentavos($linha['preco_centavos']) . ' = '
            . formatarCentavos($linha['total_centavos']) . "\n";
    }

    echo 'Subtotal: ' . formatarCentavos($pedido['subtotal_centavos']) . "\n";
    echo 'Desconto (' . $pedido['desconto_percentual'] . '%): '
        . formatarCentavos($pedido['desconto_centavos']) . "\n";
    echo 'Frete: ' . formatarCentavos($pedido['frete_centavos']) . "\n";
    echo 'Total: ' . formatarCentavos($pedido['total_centavos']) . "\n\n";
}