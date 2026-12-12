<?php
declare(strict_types=1);

const PESO_MAXIMO = 30.0;
const ADICIONAL_EXPRESSO = 1.40;
const LIMITE_FRETE_GRATIS_PADRAO = 300.0;
const LIMITE_FRETE_GRATIS_NORTE = 500.0;
const TOLERANCIA_FLOAT = 0.005;

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function normalizarRegiao(string $regiao): string
{
    return mb_strtolower(trim($regiao), 'UTF-8');
}

function valorBasePorPeso(float $peso): ?float
{
    return match (true) {
        $peso <= 0.0 || $peso > PESO_MAXIMO => null,
        $peso <= 1.0 => 12.0,
        $peso <= 5.0 => 20.0,
        $peso <= 10.0 => 32.0,
        default => 55.0,
    };
}

function multiplicadorDaRegiao(string $regiao): ?float
{
    return match ($regiao) {
        'sudeste' => 1.00,
        'sul' => 1.10,
        'centro-oeste' => 1.25,
        'nordeste' => 1.40,
        'norte' => 1.60,
        default => null,
    };
}

function prazoDaRegiao(string $regiao): int
{
    return match ($regiao) {
        'sudeste' => 2,
        'sul' => 3,
        'centro-oeste' => 4,
        'nordeste' => 6,
        'norte' => 9,
        default => 0,
    };
}

function limiteFreteGratis(string $regiao): float
{
    return match ($regiao) {
        'norte' => LIMITE_FRETE_GRATIS_NORTE,
        default => LIMITE_FRETE_GRATIS_PADRAO,
    };
}

function descreverPrazo(int $dias): string
{
    return $dias === 1 ? '1 dia útil' : "{$dias} dias úteis";
}

function calcularFrete(
    float $peso,
    string $regiao,
    float $valorPedido,
    bool $expresso = false
): array {
    $valorBase = valorBasePorPeso($peso);
    if ($valorBase === null) {
        return [
            'ok' => false,
            'valor' => 0.0,
            'prazo' => null,
            'gratis' => false,
            'mensagem' => 'Peso inválido: informe mais de 0 e até 30 kg.',
        ];
    }

    $regiaoNorm = normalizarRegiao($regiao);
    $multiplicador = multiplicadorDaRegiao($regiaoNorm);
    if ($multiplicador === null) {
        return [
            'ok' => false,
            'valor' => 0.0,
            'prazo' => null,
            'gratis' => false,
            'mensagem' => "Região desconhecida: \"{$regiao}\".",
        ];
    }

    if ($valorPedido < 0.0) {
        return [
            'ok' => false,
            'valor' => 0.0,
            'prazo' => null,
            'gratis' => false,
            'mensagem' => 'O valor do pedido não pode ser negativo.',
        ];
    }

    $prazo = prazoDaRegiao($regiaoNorm);
    $valor = $valorBase * $multiplicador;

    if (!$expresso && $valorPedido >= limiteFreteGratis($regiaoNorm)) {
        $prazoTexto = descreverPrazo($prazo);
        return [
            'ok' => true,
            'valor' => 0.0,
            'prazo' => $prazo,
            'gratis' => true,
            'mensagem' => "Frete grátis! Entrega em até {$prazoTexto}.",
        ];
    }

    if ($expresso) {
        $valor *= ADICIONAL_EXPRESSO;
        $prazo = max(1, (int) ceil($prazo / 2));
    }

    $valorFinal = round($valor, 2);
    $valorFormatado = number_format($valorFinal, 2, ',', '.');
    $prazoTexto = descreverPrazo($prazo);

    $mensagem = "Frete de R$ {$valorFormatado} para a região {$regiaoNorm}, em até {$prazoTexto}.";
    if ($expresso) {
        $mensagem .= ' (expresso)';
    }

    return [
        'ok' => true,
        'valor' => $valorFinal,
        'prazo' => $prazo,
        'gratis' => false,
        'mensagem' => $mensagem,
    ];
}

$casosDeTeste = [
    ['id' => 1,  'peso' => 0.5,   'regiao' => 'sudeste',      'pedido' => 100.0,  'expresso' => false, 'ok' => true,  'valor' => 12.00,  'prazo' => 2,    'gratis' => false, 'erroCampo' => null],
    ['id' => 2,  'peso' => 1.0,   'regiao' => 'sudeste',      'pedido' => 100.0,  'expresso' => false, 'ok' => true,  'valor' => 12.00,  'prazo' => 2,    'gratis' => false, 'erroCampo' => null],
    ['id' => 3,  'peso' => 1.01,  'regiao' => 'sudeste',      'pedido' => 100.0,  'expresso' => false, 'ok' => true,  'valor' => 20.00,  'prazo' => 2,    'gratis' => false, 'erroCampo' => null],
    ['id' => 4,  'peso' => 5.0,   'regiao' => 'sul',          'pedido' => 100.0,  'expresso' => false, 'ok' => true,  'valor' => 22.00,  'prazo' => 3,    'gratis' => false, 'erroCampo' => null],
    ['id' => 5,  'peso' => 5.01,  'regiao' => 'sul',          'pedido' => 100.0,  'expresso' => false, 'ok' => true,  'valor' => 35.20,  'prazo' => 3,    'gratis' => false, 'erroCampo' => null],
    ['id' => 6,  'peso' => 10.0,  'regiao' => 'nordeste',     'pedido' => 100.0,  'expresso' => false, 'ok' => true,  'valor' => 44.80,  'prazo' => 6,    'gratis' => false, 'erroCampo' => null],
    ['id' => 7,  'peso' => 10.01, 'regiao' => 'nordeste',     'pedido' => 100.0,  'expresso' => false, 'ok' => true,  'valor' => 77.00,  'prazo' => 6,    'gratis' => false, 'erroCampo' => null],
    ['id' => 8,  'peso' => 30.0,  'regiao' => 'norte',        'pedido' => 100.0,  'expresso' => false, 'ok' => true,  'valor' => 88.00,  'prazo' => 9,    'gratis' => false, 'erroCampo' => null],
    ['id' => 9,  'peso' => 30.01, 'regiao' => 'sudeste',      'pedido' => 100.0,  'expresso' => false, 'ok' => false, 'valor' => 0.00,   'prazo' => null, 'gratis' => false, 'erroCampo' => 'peso'],
    ['id' => 10, 'peso' => 0,     'regiao' => 'sul',          'pedido' => 100.0,  'expresso' => false, 'ok' => false, 'valor' => 0.00,   'prazo' => null, 'gratis' => false, 'erroCampo' => 'peso'],
    ['id' => 11, 'peso' => -2,    'regiao' => 'sul',          'pedido' => 100.0,  'expresso' => false, 'ok' => false, 'valor' => 0.00,   'prazo' => null, 'gratis' => false, 'erroCampo' => 'peso'],
    ['id' => 12, 'peso' => 2,     'regiao' => 'lua',          'pedido' => 100.0,  'expresso' => false, 'ok' => false, 'valor' => 0.00,   'prazo' => null, 'gratis' => false, 'erroCampo' => 'região'],
    ['id' => 13, 'peso' => 2,     'regiao' => 'sudeste',      'pedido' => 300.0,  'expresso' => false, 'ok' => true,  'valor' => 0.00,   'prazo' => 2,    'gratis' => true,  'erroCampo' => null],
    ['id' => 14, 'peso' => 2,     'regiao' => 'sudeste',      'pedido' => 299.99, 'expresso' => false, 'ok' => true,  'valor' => 20.00,  'prazo' => 2,    'gratis' => false, 'erroCampo' => null],
    ['id' => 15, 'peso' => 2,     'regiao' => 'norte',        'pedido' => 300.0,  'expresso' => false, 'ok' => true,  'valor' => 32.00,  'prazo' => 9,    'gratis' => false, 'erroCampo' => null],
    ['id' => 16, 'peso' => 2,     'regiao' => 'norte',        'pedido' => 500.0,  'expresso' => false, 'ok' => true,  'valor' => 0.00,   'prazo' => 9,    'gratis' => true,  'erroCampo' => null],
    ['id' => 17, 'peso' => 2,     'regiao' => 'sudeste',      'pedido' => 400.0,  'expresso' => true,  'ok' => true,  'valor' => 28.00,  'prazo' => 1,    'gratis' => false, 'erroCampo' => null],
    ['id' => 18, 'peso' => 7,     'regiao' => 'centro-oeste', 'pedido' => 50.0,   'expresso' => true,  'ok' => true,  'valor' => 56.00,  'prazo' => 2,    'gratis' => false, 'erroCampo' => null],
    ['id' => 19, 'peso' => 15,    'regiao' => 'nordeste',     'pedido' => 80.0,   'expresso' => true,  'ok' => true,  'valor' => 107.80, 'prazo' => 3,    'gratis' => false, 'erroCampo' => null],
    ['id' => 20, 'peso' => 4,     'regiao' => 'sul',          'pedido' => -10.0,  'expresso' => false, 'ok' => false, 'valor' => 0.00,   'prazo' => null, 'gratis' => false, 'erroCampo' => 'valor do pedido'],
    ['id' => 21, 'peso' => 2,     'regiao' => ' Sul ',        'pedido' => 100.0,  'expresso' => false, 'ok' => true,  'valor' => 22.00,  'prazo' => 3,    'gratis' => false, 'erroCampo' => null],
    ['id' => 22, 'peso' => 25,    'regiao' => 'norte',        'pedido' => 600.0,  'expresso' => false, 'ok' => true,  'valor' => 0.00,   'prazo' => 9,    'gratis' => true,  'erroCampo' => null],
    ['id' => 23, 'peso' => 0.001, 'regiao' => 'sul',          'pedido' => 0.0,    'expresso' => false, 'ok' => true,  'valor' => 13.20,  'prazo' => 3,    'gratis' => false, 'erroCampo' => null],
];

$resultadosTestes = [];
$passaram = 0;

foreach ($casosDeTeste as $caso) {
    $obtido = calcularFrete($caso['peso'], $caso['regiao'], $caso['pedido'], $caso['expresso']);

    $okBate     = ($obtido['ok'] === $caso['ok']);
    $valorBate  = (abs($obtido['valor'] - $caso['valor']) < TOLERANCIA_FLOAT);
    $prazoBate  = ($obtido['prazo'] === $caso['prazo']);
    $gratisBate = ($obtido['gratis'] === $caso['gratis']);

    $mensagemBate = true;
    if ($caso['erroCampo'] !== null) {
        $msgLower = mb_strtolower($obtido['mensagem'], 'UTF-8');
        $mensagemBate = str_contains($msgLower, $caso['erroCampo']);
    }

    $passou = $okBate && $valorBate && $prazoBate && $gratisBate && $mensagemBate;
    if ($passou) {
        $passaram++;
    }

    $resultadosTestes[] = [
        'caso' => $caso,
        'obtido' => $obtido,
        'passou' => $passou,
    ];
}

$totalTestes = count($casosDeTeste);

$pedidosSimulados = [
    ['descricao' => 'Livro técnico',        'peso' => 0.8,  'regiao' => 'Sudeste',      'pedido' => 89.90,  'expresso' => false],
    ['descricao' => 'Monitor 27"',          'peso' => 6.5,  'regiao' => 'Centro-Oeste', 'pedido' => 1250.0, 'expresso' => false],
    ['descricao' => 'Teclado mecânico',     'peso' => 1.4,  'regiao' => 'Nordeste',     'pedido' => 350.0,  'expresso' => true],
    ['descricao' => 'Encomenda espacial',   'peso' => 2.0,  'regiao' => 'lua',          'pedido' => 200.0,  'expresso' => false],
    ['descricao' => 'Geladeira industrial', 'peso' => 45.0, 'regiao' => 'Norte',        'pedido' => 3000.0, 'expresso' => false],
];

$mensagensSimuladas = [];
foreach ($pedidosSimulados as $pedido) {
    $res = calcularFrete(
        $pedido['peso'],
        $pedido['regiao'],
        $pedido['pedido'],
        $pedido['expresso']
    );
    $mensagensSimuladas[] = [
        'pedido' => $pedido,
        'resultado' => $res,
    ];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Frete</title>
</head>
<body>
    <h1>Calculadora de Frete</h1>

    <h2>Bateria de Testes</h2>
    <p><strong><?= e((string) $passaram) ?> de <?= e((string) $totalTestes) ?> testes passaram</strong></p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Entrada</th>
                <th>Esperado</th>
                <th>Obtido</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($resultadosTestes as $item): ?>
                <?php
                $c = $item['caso'];
                $o = $item['obtido'];
                $expressoTxt = $c['expresso'] ? 'sim' : 'não';
                $entradaTxt = "peso={$c['peso']}, regiao=\"{$c['regiao']}\", pedido={$c['pedido']}, expresso={$expressoTxt}";
                $esperadoTxt = "ok=" . ($c['ok'] ? 'true' : 'false')
                    . ", valor=" . number_format($c['valor'], 2, ',', '.')
                    . ", prazo=" . ($c['prazo'] === null ? 'null' : (string) $c['prazo'])
                    . ", gratis=" . ($c['gratis'] ? 'true' : 'false');
                $obtidoTxt = "ok=" . ($o['ok'] ? 'true' : 'false')
                    . ", valor=" . number_format($o['valor'], 2, ',', '.')
                    . ", prazo=" . ($o['prazo'] === null ? 'null' : (string) $o['prazo'])
                    . ", gratis=" . ($o['gratis'] ? 'true' : 'false')
                    . " | " . $o['mensagem'];
                ?>
                <tr>
                    <td><?= e((string) $c['id']) ?></td>
                    <td><?= e($entradaTxt) ?></td>
                    <td><?= e($esperadoTxt) ?></td>
                    <td><?= e($obtidoTxt) ?></td>
                    <td><?= $item['passou'] ? 'OK' : 'FALHOU' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Simulador de Pedidos</h2>
    <table>
        <thead>
            <tr>
                <th>Pedido</th>
                <th>Peso (kg)</th>
                <th>Região</th>
                <th>Valor (R$)</th>
                <th>Expresso</th>
                <th>Mensagem</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($mensagensSimuladas as $linha): ?>
                <?php
                $p = $linha['pedido'];
                $m = $linha['resultado']['mensagem'];
                ?>
                <tr>
                    <td><?= e($p['descricao']) ?></td>
                    <td><?= e(number_format($p['peso'], 3, ',', '.')) ?></td>
                    <td><?= e($p['regiao']) ?></td>
                    <td>R$ <?= e(number_format($p['pedido'], 2, ',', '.')) ?></td>
                    <td><?= $p['expresso'] ? 'sim' : 'não' ?></td>
                    <td><?= e($m) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>