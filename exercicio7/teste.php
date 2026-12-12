<?php

declare(strict_types=1);

require_once __DIR__ . '/contatos.php';

$entradaTeste = <<<TXT
# Cabeçalho de exemplo
   
Ana Silva; ana.silva@exemplo.com; (64) 99999-8888; Itumbiara
// Outro comentário
Carlos Souza; carlos@exemplo.com; 64 3432-1122; Goiânia
Ana Silva; ana.silva@exemplo.com; (64) 99999-8888; Itumbiara
A; email_invalido; 123; Uberlândia
Bruno Lima; bruno@exemplo.com; (64) 98888-7777; Catalão
TXT;

$resultado = importarContatos($entradaTeste);

var_dump($resultado);