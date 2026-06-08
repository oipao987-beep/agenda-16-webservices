<?php
// cadastro-clientes.php
session_start();

// Função que busca endereço pelo CEP usando o Web Service ViaCEP
function get_endereco($cep) {
    // Remove caracteres que não são números
    $cep = preg_replace("/[^0-9]/", "", $cep);
    if (strlen($cep) !== 8) return false;

    // Monta a URL para consulta
    $url = "https://viacep.com.br/ws/$cep/json/";
    $json = @file_get_contents($url);
    if ($json === false) return false;

    $data = json_decode($json);
    if (isset($data->erro)) return false;

    return $data;
}

// Quando o botão Buscar Endereço é apertado, o formulário é enviado para este mesmo arquivo
if (isset($_POST['btnBuscar'])) {
    $cep = $_POST['txtCEP'] ?? '';
    $endereco = get_endereco($cep);

    // Guarda os valores em sessão para manter os campos preenchidos
    $_SESSION['nome']       = $_POST['txtNome'] ?? '';
    $_SESSION['cep']        = $cep;
    $_SESSION['logradouro'] = $endereco ? $endereco->logradouro : '';
    $_SESSION['bairro']     = $endereco ? $endereco->bairro : '';
    $_SESSION['cidade']     = $endereco ? $endereco->localidade : '';
    $_SESSION['estado']     = $endereco ? $endereco->uf : '';
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dogão e CIA - Cadastro de Clientes</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background-color: #0f172a; color: #e2e8f0; }
        .w3-input { background-color: #1e2937 !important; color: white; }
        .container { max-width: 800px; margin: 40px auto; }
    </style>
</head>
<body>

<div class="w3-padding-64 container">
    <h2 class="w3-text-cyan w3-center"><i class="fas fa-dog"></i> Dogão e CIA</h2>
    <h3 class="w3-text-light-grey w3-center">Cadastro de Clientes</h3>

    <form action="" method="POST" class="w3-card w3-padding">
        
        <!-- Nome -->
        <div class="w3-row w3-section">
            <div class="w3-col" style="width:50px"><i class="fas fa-user w3-xxlarge"></i></div>
            <div class="w3-rest">
                <input class="w3-input w3-border w3-round-large" name="txtNome" type="text" 
                       placeholder="Nome Completo" value="<?php echo $_SESSION['nome'] ?? ''; ?>">
            </div>
        </div>

        <!-- CEP + Botão -->
        <div class="w3-row w3-section">
            <div class="w3-col" style="width:50px"><i class="fas fa-map-marker-alt w3-xxlarge"></i></div>
            <div class="w3-col" style="width:60%">
                <input class="w3-input w3-border w3-round-large" name="txtCEP" type="text" 
                       maxlength="8" placeholder="CEP (apenas números)" 
                       value="<?php echo $_SESSION['cep'] ?? ''; ?>">
            </div>
            <div class="w3-rest">
                <button name="btnBuscar" class="w3-button w3-blue w3-round-large" style="width:100%">
                    <i class="fas fa-search"></i> Buscar Endereço
                </button>
            </div>
        </div>
        <!-- Quando o usuário clica em Buscar, o sistema tenta completar o logradouro, bairro, cidade e estado -->

        <!-- Logradouro -->
        <div class="w3-row w3-section">
            <div class="w3-col" style="width:50px"><i class="fas fa-road w3-xxlarge"></i></div>
            <div class="w3-rest">
                <input class="w3-input w3-border w3-round-large" name="txtLogradouro" type="text" 
                       placeholder="Rua, Avenida..." value="<?php echo $_SESSION['logradouro'] ?? ''; ?>">
            </div>
        </div>

        <!-- Número -->
        <div class="w3-row w3-section">
            <div class="w3-col" style="width:50px"><span class="w3-xxlarge">Nº</span></div>
            <div class="w3-rest">
                <input class="w3-input w3-border w3-round-large" name="txtNumero" type="text" 
                       placeholder="Número" value="<?php echo $_SESSION['numero'] ?? ''; ?>">
            </div>
        </div>

        <!-- Bairro -->
        <div class="w3-row w3-section">
            <div class="w3-col" style="width:50px"><i class="fas fa-building w3-xxlarge"></i></div>
            <div class="w3-rest">
                <input class="w3-input w3-border w3-round-large" name="txtBairro" type="text" 
                       placeholder="Bairro" value="<?php echo $_SESSION['bairro'] ?? ''; ?>">
            </div>
        </div>

        <!-- Cidade -->
        <div class="w3-row w3-section">
            <div class="w3-col" style="width:50px"><i class="fas fa-city w3-xxlarge"></i></div>
            <div class="w3-rest">
                <input class="w3-input w3-border w3-round-large" name="txtCidade" type="text" 
                       placeholder="Cidade" value="<?php echo $_SESSION['cidade'] ?? ''; ?>">
            </div>
        </div>

        <!-- Estado -->
        <div class="w3-row w3-section">
            <div class="w3-col" style="width:50px"><i class="fas fa-flag w3-xxlarge"></i></div>
            <div class="w3-rest">
                <input class="w3-input w3-border w3-round-large" name="txtEstado" type="text" 
                       placeholder="Estado" value="<?php echo $_SESSION['estado'] ?? ''; ?>">
            </div>
        </div>

        <button name="btnCadastrar" class="w3-button w3-block w3-green w3-round-large w3-padding-16">
            <i class="fas fa-save"></i> Cadastrar Cliente
        </button>
    </form>
</div>

</body>
</html>
