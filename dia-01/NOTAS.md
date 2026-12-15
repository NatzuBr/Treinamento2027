Quais são os tipos escalares do PHP e o que muda com declare(strict_types=1)?
*Os tipos são bool, string, int e float.*
*O declare(strict_types=1) faz com que o php ative a tipagem estrita, por exemplo, sem a tipagem estrita o php converte o 2.9 pra 2 e uma string "5" para int 5*

Qual a diferença entre == e ===, e entre isset, empty e ???
*O == vê apenas os valores, por exemplo 1 == "1" vai dar true porque o valor em si é igual, ja o 1 === "1" vai dar false porque o tipo não é identico*
*O isset verifica se uma variavel tem significado e é diferente de null*
*O empty é o contrario do isset, ele verifica que uma variavel está vazia ou equivalente a false, e se tiver com um valor definido ele retorna true*
*o ?? devolve um valor se o outro for null, por exemplo: $resultado = $valorA ?? $valorB, se o valor A for null ele retorna o valor B, se o valor B for null ele retorna o valor A*

Quando usar match em vez de switch? Como percorrer um array com foreach usando chave e valor?
*O match é bom para obter só um resultado, já o switch é bom quando tem um muitas escolhas*
*O foreach é usado para pegar um valor específico dentro de um array, no caso eu uso foreach ($array as $key => $value) para pegar o valor específico da chave que está dentro do array*

Como rodar um script pelo terminal (php arquivo.php) e subir o servidor embutido (php -S)?
*Para rodar um script pelo terminal é só vc escrever php nome.php e executar, mas ele mostra o texto bruto as quebras de linha*
*Para subir no servidor local vc usa php -S localhost:8000 e no url no navegador vc escreve o nome do arquivo depois da /*

Por que guardar dinheiro como float é um problema? O que usar no lugar?
*É um problema pq os numeros float seguem o padrão binário IEEE 754, que faz com que não representem com precisão alguns numeros na base decimal 10, gerando imprecisões e falhas de comparação*
*O correto é fazer os centavos como int*