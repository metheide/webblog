<?php
// funcs/utils.php

function resumirTexto($texto, $limite = 100) {
    if (mb_strlen($texto) <= $limite) return $texto;
    return mb_substr($texto, 0, $limite, "UTF-8") . "...";
}

function gerarSlug($string) {
    // 1. Converte para minúsculas
    $string = mb_strtolower($string, 'UTF-8');

    // 2. Substituição manual de acentos (Funciona em qualquer servidor)
    $tabela = [
        'á'=>'a', 'à'=>'a', 'ã'=>'a', 'â'=>'a', 'ä'=>'a',
        'é'=>'e', 'è'=>'e', 'ê'=>'e', 'ë'=>'e',
        'í'=>'i', 'ì'=>'i', 'î'=>'i', 'ï'=>'i',
        'ó'=>'o', 'ò'=>'o', 'õ'=>'o', 'ô'=>'o', 'ö'=>'o',
        'ú'=>'u', 'ù'=>'u', 'û'=>'u', 'ü'=>'u',
        'ç'=>'c', 'ñ'=>'n'
    ];
    
    // Troca os caracteres acentuados
    $string = strtr($string, $tabela);

    // 3. Remove tudo que não for letra, número ou espaço
    $string = preg_replace('/[^a-z0-9\s-]/', '', $string);

    // 4. Troca espaços por hífens
    $string = preg_replace('/[\s-]+/', '-', $string);

    // 5. Remove hífens do começo e do fim
    return trim($string, '-');
}
/**
 * Transforma texto puro em lista HTML bonita.
 * @param string $texto O texto vindo do banco
 * @param string $tipo 'ul' para bolinhas (ingredientes) ou 'ol' para números (preparo)
 */
function formatarLista($texto, $tipo = 'ul') {
    // 1. Quebra o texto onde tiver "Enter" (nova linha)
    $linhas = explode("\n", $texto);
    
    // 2. Inicia a lista (com classes do Bootstrap para ficar bonito)
    // 'list-unstyled' tira as bolinhas padrão feias para usarmos as nossas
    $html = "<$tipo class='list-unstyled d-flex flex-column gap-2'>"; 
    
    foreach ($linhas as $index => $linha) {
        $linha = trim($linha); // Limpa espaços extras
        if (!empty($linha)) {
            
            if ($tipo == 'ul') {
                // ESTILO INGREDIENTES (Com Checkbox falso)
                $html .= "
                <li class='d-flex align-items-start gap-2'>
                    <span class='text-warning mt-1'>●</span>
                    <span class='flex-grow-1'>" . htmlspecialchars($linha) . "</span>
                </li>";
            
            } else {
                // ESTILO MODO DE PREPARO (Com Números Grandes)
                $numero = $index + 1;
                $html .= "
                <li class='d-flex gap-3 mb-2'>
                    <div class='flex-shrink-0 d-flex align-items-center justify-content-center bg-warning text-dark fw-bold rounded-circle' 
                         style='width: 30px; height: 30px;'>{$numero}</div>
                    <div class='flex-grow-1 pt-1'>" . htmlspecialchars($linha) . "</div>
                </li>";
            }
        }
    }
    
    $html .= "</$tipo>";
    return $html;
}
?>