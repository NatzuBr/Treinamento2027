<?php
declare(strict_types=1);

$produtos = [
    ['nome' => 'Cidre',           'peso' => 0.75, 'preco' => 18.90, 'estoque' => 24, 'ativo' => true],
    ['nome' => 'Jus de pomme',    'peso' => 1.00, 'preco' => 12.50, 'estoque' => 0,  'ativo' => true],
    ['nome' => 'Vinaigre',        'peso' => 0.50, 'preco' => 9.80,  'estoque' => 15, 'ativo' => false],
    ['nome' => 'Confiture',       'peso' => 0.35, 'preco' => 14.00, 'estoque' => 40, 'ativo' => true],
    ['nome' => 'Moutarde',        'peso' => 0.20, 'preco' => 7.50,  'estoque' => 5,  'ativo' => true],
    ['nome' => 'Miel de lavande', 'peso' => 0.50, 'preco' => 32.00, 'estoque' => 8,  'ativo' => true],
    ['nome' => "Huile d'olive",   'peso' => 1.00, 'preco' => 45.90, 'estoque' => 3,  'ativo' => false],
    ['nome' => 'Épices',          'peso' => 0.10, 'preco' => 6.90,  'estoque' => 60, 'ativo' => true],
    ['nome' => 'Pâté',            'peso' => 0.30, 'preco' => 21.00, 'estoque' => 0,  'ativo' => true],
    ['nome' => 'Tisane',          'peso' => 0.15, 'preco' => 11.30, 'estoque' => 18, 'ativo' => true],
];

function situacaoDoEstoque(int $estoque): string
{
    return match (true) {
        $estoque <= 0 => 'Esgotado',
        $estoque <= 9 => 'Baixo',
        default => 'Normal',
    };
}

function resumirProdutos(array $produtos): array
{
    $ativos = 0;
    $inativos = 0;
    $valorEstoque = 0.0;
    $pesoEstoque = 0.0;
    $somaPrecos = 0.0;
    $maisCaro = null;
    $maisBarato = null;
    $porSituacao = [
        'Esgotado' => 0,
        'Baixo' => 0,
        'Normal' => 0,
    ];

    foreach ($produtos as $p) {
        if (!$p['ativo']) {
            $inativos++;
            continue;
        }

        $ativos++;
        $valorEstoque += $p['preco'] * $p['estoque'];
        $pesoEstoque += $p['peso'] * $p['estoque'];
        $somaPrecos += $p['preco'];

        $situacao = situacaoDoEstoque($p['estoque']);
        $porSituacao[$situacao]++;

        if ($maisCaro === null || $p['preco'] > $maisCaro['preco']) {
            $maisCaro = ['nome' => $p['nome'], 'preco' => $p['preco']];
        }

        if ($maisBarato === null || $p['preco'] < $maisBarato['preco']) {
            $maisBarato = ['nome' => $p['nome'], 'preco' => $p['preco']];
        }
    }

    $primeiroUrgente = null;
    foreach ($produtos as $p) {
        if (!$p['ativo']) {
            continue;
        }

        $situacao = situacaoDoEstoque($p['estoque']);
        if ($situacao === 'Esgotado' || $situacao === 'Baixo') {
            $primeiroUrgente = $p['nome'];
            break;
        }
    }

    $precoMedio = $ativos > 0 ? $somaPrecos / $ativos : null;

    return [
        'ativos' => $ativos,
        'inativos' => $inativos,
        'valorEstoque' => $valorEstoque,
        'pesoEstoque' => $pesoEstoque,
        'precoMedio' => $precoMedio,
        'maisCaro' => $maisCaro,
        'maisBarato' => $maisBarato,
        'porSituacao' => $porSituacao,
        'primeiroUrgente' => $primeiroUrgente,
    ];
}

function lotesParaReposicao(int $estoqueAtual, int $tamanhoDoLote, int $meta): array
{
    if ($tamanhoDoLote <= 0) {
        return ['lotes' => 0, 'estoqueFinal' => $estoqueAtual];
    }

    $lotes = 0;
    $estoqueFinal = $estoqueAtual;

    while ($estoqueFinal < $meta) {
        $estoqueFinal += $tamanhoDoLote;
        $lotes++;
    }

    return ['lotes' => $lotes, 'estoqueFinal' => $estoqueFinal];
}

function tabelaDeDescontos(float $preco, int $de, int $ate, int $passo): array
{
    if ($passo <= 0) {
        return [];
    }

    $linhas = [];
    for ($pct = $de; $pct <= $ate; $pct += $passo) {
        $precoComDesconto = round($preco * (1 - $pct / 100), 2);
        $linhas[] = [
            'percentual' => $pct,
            'preco' => $precoComDesconto,
        ];
    }

    return $linhas;
}

$resumo = resumirProdutos($produtos);

$reposicao = null;
if ($resumo['primeiroUrgente'] !== null) {
    $estoqueUrgente = 0;
    foreach ($produtos as $p) {
        if ($p['ativo'] && $p['nome'] === $resumo['primeiroUrgente']) {
            $estoqueUrgente = $p['estoque'];
            break;
        }
    }
    $reposicao = lotesParaReposicao($estoqueUrgente, 12, 30);
}

$descontosMaisCaro = $resumo['maisCaro'] !== null
    ? tabelaDeDescontos($resumo['maisCaro']['preco'], 0, 25, 5)
    : [];

$resVazio = resumirProdutos([]);
$resInativos = resumirProdutos([
    ['nome' => 'Vinaigre',      'peso' => 0.50, 'preco' => 9.80,  'estoque' => 15, 'ativo' => false],
    ['nome' => "Huile d'olive", 'peso' => 1.00, 'preco' => 45.90, 'estoque' => 3,  'ativo' => false],
]);
$resUmItem = resumirProdutos([
    ['nome' => 'Cidre', 'peso' => 0.75, 'preco' => 18.90, 'estoque' => 24, 'ativo' => true],
]);
$resEmpate = resumirProdutos([
    ['nome' => 'Miel de lavande', 'peso' => 0.50, 'preco' => 32.00, 'estoque' => 8, 'ativo' => true],
    ['nome' => 'Truffe',          'peso' => 0.10, 'preco' => 32.00, 'estoque' => 4, 'ativo' => true],
]);

$testes = [
    ['nome' => 'Lista vazia', 'ok' => $resVazio['ativos'] === 0 && $resVazio['inativos'] === 0 && $resVazio['precoMedio'] === null && $resVazio['maisCaro'] === null && $resVazio['primeiroUrgente'] === null],
    ['nome' => 'Só inativos', 'ok' => $resInativos['ativos'] === 0 && $resInativos['inativos'] === 2 && $resInativos['precoMedio'] === null],
    ['nome' => 'Um item (Cidre)', 'ok' => $resUmItem['ativos'] === 1 && abs($resUmItem['valorEstoque'] - 453.60) < 0.005 && $resUmItem['maisCaro']['nome'] === 'Cidre' && $resUmItem['maisBarato']['nome'] === 'Cidre' && $resUmItem['primeiroUrgente'] === null],
    ['nome' => 'Empate de preço (vence o primeiro)', 'ok' => $resEmpate['ativos'] === 2 && $resEmpate['maisCaro']['nome'] === 'Miel de lavande' && $resEmpate['maisBarato']['nome'] === 'Miel de lavande' && $resEmpate['primeiroUrgente'] === 'Miel de lavande'],
    ['nome' => 'lotesParaReposicao(0, 12, 30)',  'ok' => lotesParaReposicao(0, 12, 30)  === ['lotes' => 3, 'estoqueFinal' => 36]],
    ['nome' => 'lotesParaReposicao(30, 12, 30)', 'ok' => lotesParaReposicao(30, 12, 30) === ['lotes' => 0, 'estoqueFinal' => 30]],
    ['nome' => 'lotesParaReposicao(29, 12, 30)', 'ok' => lotesParaReposicao(29, 12, 30) === ['lotes' => 1, 'estoqueFinal' => 41]],
    ['nome' => 'lotesParaReposicao(5, 10, 5)',   'ok' => lotesParaReposicao(5, 10, 5)   === ['lotes' => 0, 'estoqueFinal' => 5]],
    ['nome' => 'lotesParaReposicao(0, 0, 30)',   'ok' => lotesParaReposicao(0, 0, 30)   === ['lotes' => 0, 'estoqueFinal' => 0]],
    ['nome' => 'lotesParaReposicao(0, -5, 30)',  'ok' => lotesParaReposicao(0, -5, 30)  === ['lotes' => 0, 'estoqueFinal' => 0]],
    ['nome' => 'tabelaDeDescontos(32, 0, 25, 5)',   'ok' => count(tabelaDeDescontos(32.00, 0, 25, 5)) === 6],
    ['nome' => 'tabelaDeDescontos(100, 10, 10, 5)', 'ok' => tabelaDeDescontos(100.0, 10, 10, 5) === [['percentual' => 10, 'preco' => 90.00]]],
    ['nome' => 'tabelaDeDescontos(100, 0, 20, 0)',  'ok' => tabelaDeDescontos(100.0, 0, 20, 0) === []],
];

$passaram = 0;
foreach ($testes as $t) {
    if ($t['ok']) {
        $passaram++;
    }
}
$totalTestes = count($testes);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Produtos e Testes</title>
</head>
<body>

    <h1>Relatório de Estoque</h1>

    <p>Ativos: <?= $resumo['ativos'] ?> | Inativos: <?= $resumo['inativos'] ?></p>
    <p>Valor total em estoque: R$ <?= number_format($resumo['valorEstoque'], 2, ',', '.') ?></p>
    <p>Peso total em estoque: <?= number_format($resumo['pesoEstoque'], 2, ',', '.') ?> kg</p>
    <p>Preço médio (ativos): <?= $resumo['precoMedio'] !== null ? 'R$ ' . number_format($resumo['precoMedio'], 2, ',', '.') : '-' ?></p>
    <p>Mais caro: <?= $resumo['maisCaro'] ? htmlspecialchars($resumo['maisCaro']['nome']) : '-' ?> | Mais barato: <?= $resumo['maisBarato'] ? htmlspecialchars($resumo['maisBarato']['nome']) : '-' ?></p>
    <p>Por situação (ativos): Esgotado: <?= $resumo['porSituacao']['Esgotado'] ?> | Baixo: <?= $resumo['porSituacao']['Baixo'] ?> | Normal: <?= $resumo['porSituacao']['Normal'] ?></p>

    <h2>Catálogo de Produtos</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Produto</th>
                <th>Peso (kg)</th>
                <th>Preço</th>
                <th>Estoque</th>
                <th>Situação</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produtos as $p): ?>
                <?php $sit = situacaoDoEstoque($p['estoque']); ?>
                <tr>
                    <td><?= htmlspecialchars($p['nome']) ?></td>
                    <td><?= number_format($p['peso'], 2, ',', '.') ?></td>
                    <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
                    <td><?= $p['estoque'] ?></td>
                    <td><?= $sit ?></td>
                    <td><?= $p['ativo'] ? 'Ativo' : 'Inativo' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Reposição do Primeiro Urgente</h2>
    <?php if ($resumo['primeiroUrgente'] !== null && $reposicao !== null): ?>
        <p>
            Produto: <?= htmlspecialchars($resumo['primeiroUrgente']) ?> —
            Lotes: <?= $reposicao['lotes'] ?> —
            Estoque final: <?= $reposicao['estoqueFinal'] ?>
        </p>
    <?php else: ?>
        <p>Nenhum produto ativo com estoque urgente.</p>
    <?php endif; ?>

    <?php if ($resumo['maisCaro'] !== null): ?>
        <h2>Tabela de Descontos — <?= htmlspecialchars($resumo['maisCaro']['nome']) ?></h2>
        <table border="1">
            <thead>
                <tr>
                    <th>Desconto</th>
                    <th>Preço Final</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($descontosMaisCaro as $linha): ?>
                    <tr>
                        <td><?= $linha['percentual'] ?>%</td>
                        <td>R$ <?= number_format($linha['preco'], 2, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <h2>Testes Automatizados (<?= $passaram ?>/<?= $totalTestes ?> passaram)</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Caso de Teste</th>
                <th>Resultado</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($testes as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['nome']) ?></td>
                    <td><?= $t['ok'] ? 'PASSOU' : 'FALHOU' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>