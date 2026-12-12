<?php
declare(strict_types=1);

$textoA = <<<TXT
# Contatos para importar (formato: nome; e-mail; telefone; cidade)
maria da silva; Maria.Silva@Example.com; (11) 98765-4321; são paulo

JOSÉ   DOS  SANTOS;jose.santos@example.com;11 3456-7890;Belo Horizonte
ana paula;ana.paula@example;(21) 99999-0000;Rio de Janeiro
João Pedro; joao.pedro@example.com; 12345; Curitiba
luiza; luiza@example.com; (31) 91234-5678;
maria da silva; MARIA.SILVA@EXAMPLE.COM; (11) 98765-4321; São Paulo
# linha de comentário no meio
carlos eduardo; carlos@example.com; 11 98888-7777
b; bia@example.com; (41) 3333-4444; Londrina
   
Édson Filho; edson.filho@example.com; (62) 3232-1010; Goiânia
fernanda lima; fernanda.lima@example.com; (85) 98765-0000; Fortaleza; extra
TXT;

function semAcentos(string $texto): string {
    $minuscula = mb_strtolower($texto, 'UTF-8');
    $acentos = [
        'á' => 'a',
        'à' => 'a',
        'â' => 'a',
        'ã' => 'a',
        'ä' => 'a',
        'é' => 'e',
        'è' => 'e',
        'ê' => 'e',
        'ë' => 'e',
        'í' => 'i',
        'ì' => 'i',
        'î' => 'i',
        'ï' => 'i',
        'ò' => 'o',
        'ô' => 'o',
        'õ' => 'o',
        'ö' => 'o',
        'ú' => 'u',
        'ù' => 'u',
        'û' => 'u',
        'ü' => 'u',
        'ç' => 'c',
        'ñ' => 'n'
    ];

    return strtr($minuscula, $acentos);


}

function tituloComParticulas(string $texto): string {
    $textoLimpo = trim($texto);
    $textoLimpo = preg_replace('/\s+/u', ' ', $textoLimpo);
    $minuscula = mb_strtolower($textoLimpo, 'UTF-8');

    $particulas = ['da', 'de', 'do', 'das', 'dos', 'e'];
    $palavras = explode(' ', $minuscula);
    $resultado = [];

    foreach ($palavras as $indice => $palavra) {
        if ($indice > 0 && in_array($palavra, $particulas, true)) {
            $resultado[] = $palavra;
        } else {
            $primeira = mb_strtoupper(mb_substr($palavra, 0, 1, 'UTF-8'), 'UTF-8');
            $resto = mb_substr($palavra, 1, null, 'UTF-8');
            $resultado[] = $primeira . $resto;
        }
    }

    return implode(' ', $resultado);
}

function normalizarEmail(string $email): string {
    $minuscula = mb_strtolower(trim($email), 'UTF-8');

    return $minuscula;

}

function normalizarTelefone(string $telefone): ?string {
    $digito = (string) preg_replace('/\D+/u', '', $telefone);
    $tamanho = mb_strlen($digito, 'UTF-8');

    if ($tamanho !== 10 && $tamanho !== 11){
        return null;
    } 
    
    $ddd = mb_substr($digito, 0, 2, 'UTF-8');
    $resto = mb_substr($digito, 2, null, 'UTF-8');
    $frente = mb_substr($resto, 0, mb_strlen($resto, 'UTF-8') -4, 'UTF-8');
    $tras = mb_substr($resto, -4, 4, 'UTF-8');

    return sprintf('(%s) %s-%s', $ddd, $frente, $tras);


}

function separarLinhas(string $texto): array {
    if ($texto === '') {
        return [
            'linhas' => [],
            'ignoradas' => 0,
        ];
    }

    $linhas = preg_split('/\R/u', $texto);
    if ($linhas === false) {
        return [
            'linhas' => [],
            'ignoradas' => 0,
        ];
    }

    $resultado = [];
    $ignoradas = 0;

    foreach($linhas as $indice => $linha) {
        $limpa = trim($linha);

        if ($limpa === '') {
            $ignoradas++;
            continue;
        }

        $resultado[] = [
            'numero' => $indice + 1,
            'texto' => $limpa,
        ];
    }

    return [
        'linhas' => $resultado,
        'ignoradas' => $ignoradas,
    ];

}



function importarContatos(string $texto): array
{
    $aceitos = [];
    $rejeitados = [];
    $ignoradas = 0;
    $porMotivo = [
        'campos' => 0,
        'nome' => 0,
        'email' => 0,
        'telefone' => 0,
        'duplicado' => 0,
    ];

    if (trim($texto) === '') {
        return [
            'aceitos' => $aceitos,
            'rejeitados' => $rejeitados,
            'ignoradas' => $ignoradas,
            'porMotivo' => $porMotivo,
        ];
    }

    $linhas = preg_split('/\R/', $texto);
    if ($linhas === false) {
        return [
            'aceitos' => $aceitos,
            'rejeitados' => $rejeitados,
            'ignoradas' => $ignoradas,
            'porMotivo' => $porMotivo,
        ];
    }

    $vistos = [];

    foreach ($linhas as $indice => $linhaOriginal) {
        $numeroLinha = $indice + 1;
        $linha = trim($linhaOriginal);

        if ($linha === '' || str_starts_with($linha, '#') || str_starts_with($linha, '//')) {
            $ignoradas++;
            continue;
        }

        // Ajusta o delimitador (ex.: ';', '|' ou ',') conforme o enunciado
        $partes = array_map('trim', explode(';', $linha));
        if (count($partes) < 4) {
            $porMotivo['campos']++;
            $rejeitados[] = [
                'linha' => $numeroLinha,
                'motivo' => 'campos',
                'mensagem' => 'Quantidade de campos insuficiente.',
                'texto' => $linha,
            ];
            continue;
        }

        [$nome, $email, $telefone, $cidade] = $partes;

        if (mb_strlen($nome, 'UTF-8') < 2) {
            $porMotivo['nome']++;
            $rejeitados[] = [
                'linha' => $numeroLinha,
                'motivo' => 'nome',
                'mensagem' => 'Nome inválido.',
                'texto' => $linha,
            ];
            continue;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $porMotivo['email']++;
            $rejeitados[] = [
                'linha' => $numeroLinha,
                'motivo' => 'email',
                'mensagem' => 'E-mail inválido.',
                'texto' => $linha,
            ];
            continue;
        }

        $telefoneLimpo = (string) preg_replace('/\D+/u', '', $telefone);
        $tamanhoTelefone = mb_strlen($telefoneLimpo, 'UTF-8');
        if ($tamanhoTelefone !== 10 && $tamanhoTelefone !== 11) {
            $porMotivo['telefone']++;
            $rejeitados[] = [
                'linha' => $numeroLinha,
                'motivo' => 'telefone',
                'mensagem' => 'Telefone inválido.',
                'texto' => $linha,
            ];
            continue;
        }

        $chaveDuplicado = mb_strtolower($email, 'UTF-8');
        if (isset($vistos[$chaveDuplicado])) {
            $porMotivo['duplicado']++;
            $rejeitados[] = [
                'linha' => $numeroLinha,
                'motivo' => 'duplicado',
                'mensagem' => 'Contato duplicado.',
                'texto' => $linha,
            ];
            continue;
        }

        $vistos[$chaveDuplicado] = true;

        $aceitos[] = [
            'linha' => $numeroLinha,
            'nome' => $nome,
            'email' => $email,
            'telefone' => $telefoneLimpo,
            'cidade' => $cidade,
        ];
    }

    return [
        'aceitos' => $aceitos,
        'rejeitados' => $rejeitados,
        'ignoradas' => $ignoradas,
        'porMotivo' => $porMotivo,
    ];
}