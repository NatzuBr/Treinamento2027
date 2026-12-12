<?php
declare(strict_types=1);

$vendas = [
    ['id' => 1,  'cliente' => 'Ana',   'produto' => 'Cidre',        'categoria' => 'Bebidas',   'valor' => 56.70, 'qtd' => 3, 'data' => '2026-09-03', 'pago' => true],
    ['id' => 2,  'cliente' => 'Bruno', 'produto' => 'Confiture',    'categoria' => 'Mercearia', 'valor' => 28.00, 'qtd' => 2, 'data' => '2026-09-14', 'pago' => true],
    ['id' => 3,  'cliente' => 'Ana',   'produto' => 'Miel',         'categoria' => 'Mercearia', 'valor' => 64.00, 'qtd' => 2, 'data' => '2026-09-21', 'pago' => false],
    ['id' => 4,  'cliente' => 'Carla', 'produto' => 'Jus de pomme', 'categoria' => 'Bebidas',   'valor' => 37.50, 'qtd' => 3, 'data' => '2026-10-02', 'pago' => true],
    ['id' => 5,  'cliente' => 'Bruno', 'produto' => 'Cidre',        'categoria' => 'Bebidas',   'valor' => 94.50, 'qtd' => 5, 'data' => '2026-10-05', 'pago' => true],
    ['id' => 6,  'cliente' => 'Diego', 'produto' => 'Épices',       'categoria' => 'Mercearia', 'valor' => 13.80, 'qtd' => 2, 'data' => '2026-10-11', 'pago' => false],
    ['id' => 7,  'cliente' => 'Carla', 'produto' => 'Tisane',       'categoria' => 'Bebidas',   'valor' => 22.60, 'qtd' => 2, 'data' => '2026-10-19', 'pago' => true],
    ['id' => 8,  'cliente' => 'Ana',   'produto' => 'Pâté',         'categoria' => 'Frios',     'valor' => 63.00, 'qtd' => 3, 'data' => '2026-10-27', 'pago' => true],
    ['id' => 9,  'cliente' => 'Elisa', 'produto' => 'Moutarde',     'categoria' => 'Mercearia', 'valor' => 15.00, 'qtd' => 2, 'data' => '2026-11-04', 'pago' => true],
    ['id' => 10, 'cliente' => 'Diego', 'produto' => 'Pâté',         'categoria' => 'Frios',     'valor' => 42.00, 'qtd' => 2, 'data' => '2026-11-08', 'pago' => true],
    ['id' => 11, 'cliente' => 'Bruno', 'produto' => 'Jus de pomme', 'categoria' => 'Bebidas',   'valor' => 25.00, 'qtd' => 2, 'data' => '2026-11-15', 'pago' => false],
    ['id' => 12, 'cliente' => 'Elisa', 'produto' => 'Cidre',        'categoria' => 'Bebidas',   'valor' => 37.80, 'qtd' => 2, 'data' => '2026-11-22', 'pago' => true],
];

function vendasPagas(array $vendas): array {
    return array_values(array_filter($vendas, fn($venda) => $venda['pago']));
}

function somarValores(array $vendas): float {
    return round(array_sum(array_column($vendas, 'valor')), 2);
}

function totaisPor(array $vendas, string $campo): array {
    $totais = [];

    foreach ($vendas as $venda) {
        $chave = $venda[$campo];
        $totais[$chave] = ($totais[$chave] ?? 0) + $venda['valor'];
    }

    $totais = array_map(fn($total) => round($total, 2), $totais);

    uksort($totais, fn($a, $b) => ($totais[$b] <=> $totais[$a]) ?: ($a <=> $b));

    return $totais;
}

function maioresTotais(array $totais, int $quantidade): array {
    return array_slice($totais, 0, $quantidade); 

}

function totaisPorMes(array $vendas): array {
    $vendasMes = [];
    
    foreach ($vendas as $venda) {
        $mes = substr($venda['data'], 0, 7);
        $vendasMes[$mes] = ($vendasMes[$mes] ?? 0) + $venda['valor'];
    }

    $vendasMes = array_map(fn($total) => round($total, 2), $vendasMes);
    ksort($vendasMes, SORT_STRING);

    return $vendasMes;
}

function ordenarVendas(array $vendas, string $campo, bool $decrescente = false): array {
    $copia = $vendas;

    usort($copia, function  (array $a, array $b) use ($campo, $decrescente): int {
        if ($decrescente === true) {
            return $b[$campo] <=> $a[$campo];
        }

        else {
            return $a[$campo] <=> $b[$campo];
        }
    });

    return $copia;
}

function ordenarPorClienteEDataDesc(array $vendas): array {
    $copia =$vendas;

    usort($copia, function (array $a, array $b): int {
        return [$a['cliente'], $b['cliente']] <=> [$b['data'], $a['data']];
    });

    return $copia;
}

function clientesUnicos(array $vendas): array {
    $unicos = [];

    foreach ($vendas as $venda) {
        if (!in_array( $venda['cliente'], $unicos, true)) {
            $unicos[] = $venda['cliente'];
        }
    }

    return $unicos;
}

function quantidadePorProduto(array $vendas): array {
    $totaisqtd = [];

    foreach ($vendas as $venda) {
        $produto = $venda['produto'];
        $qtd = $venda['qtd'] ?? 0;
        $totaisqtd[$produto] = ($totaisqtd[$produto] ?? 0) + $qtd;
    }

    uksort($totaisqtd, function (string $prodA, string $prodB) use ($totaisqtd): int {
        return [$totaisqtd[$prodB], $prodA] <=> [$totaisqtd[$prodA], $prodB];
    });

    return $totaisqtd;
}

function paginar(array $lista, int $pagina, int $porPagina): array
{
    if ($lista === []) {
        return [
            'itens' => [],
            'pagina' => 1,
            'totalPaginas' => 0,
        ];
    }

    if ($porPagina < 1) {
        $porPagina = 1;
    }

    $totalPaginas = (int) ceil(count($lista) / $porPagina);

    if ($pagina < 1) {
        $pagina = 1;
    } elseif ($pagina > $totalPaginas) {
        $pagina = $totalPaginas;
    }

    $inicio = ($pagina - 1) * $porPagina;
    $itens = array_slice($lista, $inicio, $porPagina);

    return [
        'itens' => $itens,
        'pagina' => $pagina,
        'totalPaginas' => $totalPaginas,
    ];
}

function resumoGeral(array $vendas): array
{
    $quantidade = count($vendas);
    $pagasLista = vendasPagas($vendas);
    $pagas = count($pagasLista);
    $pendentes = $quantidade - $pagas;

    $totalGeral = somarValores($vendas);
    $totalPago = somarValores($pagasLista);
    $totalPendente = round($totalGeral - $totalPago, 2);

    if ($pagas === 0) {
        return [
            'quantidade' => $quantidade,
            'pagas' => $pagas,
            'pendentes' => $pendentes,
            'totalGeral' => $totalGeral,
            'totalPago' => $totalPago,
            'totalPendente' => $totalPendente,
            'ticketMedio' => null,
            'maiorVendaPaga' => null,
            'menorVendaPaga' => null,
        ];
    }

    $ticketMedio = round($totalPago / $pagas, 2);

    $maiorVendaPaga = $pagasLista[0];
    $menorVendaPaga = $pagasLista[0];

    foreach ($pagasLista as $venda) {
        if ($venda['valor'] > $maiorVendaPaga['valor']) {
            $maiorVendaPaga = $venda;
        }

        if ($venda['valor'] < $menorVendaPaga['valor']) {
            $menorVendaPaga = $venda;
        }
    }

    return [
        'quantidade' => $quantidade,
        'pagas' => $pagas,
        'pendentes' => $pendentes,
        'totalGeral' => $totalGeral,
        'totalPago' => $totalPago,
        'totalPendente' => $totalPendente,
        'ticketMedio' => $ticketMedio,
        'maiorVendaPaga' => $maiorVendaPaga,
        'menorVendaPaga' => $menorVendaPaga,
    ];
}

var_dump(resumoGeral($vendas));
