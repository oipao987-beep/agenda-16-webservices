<?php
// buscar-cep.php

// Esta função consulta o Web Service ViaCEP para obter dados de endereço a partir do CEP.
function get_endereco($cep) {
    // Remove tudo que não for número (por exemplo traços, pontos ou espaços)
    $cep = preg_replace("/[^0-9]/", "", $cep);

    // Valida se o CEP possui exatamente 8 dígitos
    if (strlen($cep) !== 8) {
        return false;
    }

    // Monta a URL do serviço ViaCEP
    $url = "https://viacep.com.br/ws/$cep/json/";

    // Faz a requisição para o serviço externo
    $json = @file_get_contents($url);

    if ($json === false) {
        return false;
    }

    // Converte o retorno JSON em objeto PHP
    $endereco = json_decode($json);

    // Verifica se o CEP não foi encontrado
    if (isset($endereco->erro)) {
        return false;
    }

    return $endereco;
}

// Se o arquivo for acessado via POST, significa que alguém enviou um CEP para busca
if (isset($_POST['cep'])) {
    $resultado = get_endereco($_POST['cep']);

    if ($resultado) {
        // Resposta em JSON com os dados de endereço
        echo json_encode([
            'sucesso' => true,
            'logradouro' => $resultado->logradouro,
            'bairro'     => $resultado->bairro,
            'cidade'     => $resultado->localidade,
            'estado'     => $resultado->uf
        ]);
    } else {
        // Retorna falso se não encontrou endereço ou ocorreu erro
        echo json_encode(['sucesso' => false]);
    }
}
?>