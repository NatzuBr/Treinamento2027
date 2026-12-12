<?php
declare(strict_types=1);

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$sistema = [
    '00123' => 10,
    '123'   => 4,
    '45'    => 7,
    '045'   => 0,
    '9001'  => 12,
    '7'     => 3,
    'A-100' => 5,
    'B-200' => null,
];

$contagem = [
    '00123' => 10,
    '123'   => 6,
    '45'    => 7,
    '9001'  => 11,
    '8'     => 2,
    'A-100' => 5,
    'C-300' => 1,
    'B-200' => 0,
];

function normalizarSku(int|string $sku): string
{
    return mb_strtoupper(trim((string) $sku), 'UTF-8');
}

function listarSkus(array $sistema, array $contagem): array
{
    $lista = [];
    $vistos = [];

    foreach ($sistema as $chave => $valor) {
        $sku = normalizarSku($chave);

        if (!isset($vistos[$sku])) {
            $vistos[$sku] = true;
            $lista[] = $sku;
        }
    }

    foreach ($contagem as $chave => $valor) {
        $sku = normalizarSku($chave);

        if (!isset($vistos[$sku])) {
            $vistos[$sku] = true;
            $lista[] = $sku;
        }
    }

    return $lista;
}

function classificarSku(string $sku, array $sistema, array $contagem): array
{
    $skuNormalizado = normalizarSku($sku);

    $existeSistema = false;
    $qtdSistema = null;
    foreach ($sistema as $chave => $valor) {
        if (normalizarSku($chave) === $skuNormalizado) {
            $existeSistema = true;
            $qtdSistema = ($valor !== null) ? (int) $valor : null;
            break;
        }
    }

    $existeContagem = false;
    $qtdContagem = null;
    foreach ($contagem as $chave => $valor) {
        if (normalizarSku($chave) === $skuNormalizado) {
            $existeContagem = true;
            $qtdContagem = ($valor !== null) ? (int) $valor : null;
            break;
        }
    }

    $categoria = 'nao_encontrado';
    $diferenca = null;

    if (($existeSistema && $qtdSistema === null) || ($existeContagem && $qtdContagem === null)) {
        $categoria = 'saldo_ausente';
    } elseif ($existeSistema && $existeContagem) {
        $diferenca = $qtdContagem - $qtdSistema;
        $categoria = ($diferenca === 0) ? 'igual' : 'divergencia';
    } elseif ($existeSistema) {
        $categoria = 'somente_sistema';
    } elseif ($existeContagem) {
        $categoria = 'somente_contagem';
    }

    return [
        'sku' => $skuNormalizado,
        'categoria' => $categoria,
        'sistema' => $qtdSistema,
        'contagem' => $qtdContagem,
        'diferenca' => $diferenca,
    ];
}

function conciliar(array $sistema, array $contagem): array
{
    $skusUnicos = [];

    foreach ($sistema as $chave => $valor) {
        $skuNormalizado = normalizarSku($chave);
        if (!in_array($skuNormalizado, $skusUnicos, true)) {
            $skusUnicos[] = $skuNormalizado;
        }
    }

    foreach ($contagem as $chave => $valor) {
        $skuNormalizado = normalizarSku($chave);
        if (!in_array($skuNormalizado, $skusUnicos, true)) {
            $skusUnicos[] = $skuNormalizado;
        }
    }

    usort($skusUnicos, static function (string $a, string $b): int {
        return strcmp($a, $b);
    });

    $resultado = [];

    foreach ($skusUnicos as $sku) {
        $resultado[] = classificarSku($sku, $sistema, $contagem);
    }

    return $resultado;
}

$itens = conciliar($sistema, $contagem);

$linhasTabela = [];

foreach ($itens as $item) {
    $sku = (string) $item['sku'];
    $categoria = (string) $item['categoria'];

    if ($item['sistema'] !== null) {
        $txtSistema = (string) $item['sistema'];
    } elseif ($categoria === 'saldo_ausente') {
        $txtSistema = '(sem saldo)';
    } else {
        $txtSistema = '—';
    }

    $txtContagem = ($item['contagem'] !== null) ? (string) $item['contagem'] : '—';

    if ($item['diferenca'] === null) {
        $txtDiferenca = '—';
    } elseif ($item['diferenca'] > 0) {
        $txtDiferenca = '+' . $item['diferenca'];
    } else {
        $txtDiferenca = (string) $item['diferenca'];
    }

    $linhasTabela[] = [
        'sku' => e($sku),
        'sistema' => e($txtSistema),
        'contagem' => e($txtContagem),
        'diferenca' => e($txtDiferenca),
        'categoria' => e($categoria),
        'classe' => 'cat-' . e($categoria),
    ];
}
?>

<table>
    <thead>
        <tr>
            <th>SKU</th>
            <th>Sistema</th>
            <th>Contagem</th>
            <th>Diferença</th>
            <th>Categoria</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($linhasTabela as $linha): ?>
            <tr>
                <td><?= $linha['sku'] ?></td>
                <td><?= $linha['sistema'] ?></td>
                <td><?= $linha['contagem'] ?></td>
                <td><?= $linha['diferenca'] ?></td>
                <td class="<?= $linha['classe'] ?>"><?= $linha['categoria'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>