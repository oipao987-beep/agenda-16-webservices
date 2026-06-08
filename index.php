<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Services - Apresentação | Sérgio</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <header>
        <h1>🌐 Web Services</h1>
        <p>Apresentação para Enlatados Juarez</p>
    </header>

    <main>
        <section>
            <h2>1. O que são Web Services?</h2>
            <p>Web Services são <strong>interfaces</strong> que permitem a comunicação entre sistemas diferentes via rede, utilizando principalmente o protocolo <strong>HTTP</strong>.</p>
            <p>Eles permitem que aplicações troquem informações independentemente de linguagem ou plataforma.</p>
        </section>

        <section>
            <h2>2. Principais Protocolos</h2>
            <div class="cards">
                <div class="card">
                    <h3>SOAP</h3>
                    <p>Protocolo robusto baseado em XML. Mais formal e com segurança integrada.</p>
                </div>
                <div class="card">
                    <h3>REST</h3>
                    <p>Mais leve e flexível. Usa HTTP (GET, POST, PUT, DELETE). <strong>Mais usado hoje</strong>.</p>
                </div>
                <div class="card">
                    <h3>XML-RPC</h3>
                    <p>Simples, mas menos utilizado atualmente.</p>
                </div>
            </div>
        </section>

        <section>
            <h2>3. Exemplo Prático: ViaCEP</h2>
            <p>Vamos usar o Web Service gratuito <strong>https://viacep.com.br</strong> para buscar endereços.</p>
            
            <!-- Formulário simples que envia o CEP para este mesmo arquivo -->
            <form action="index.php" method="POST" class="form-cep">
                <input type="text" name="cep" placeholder="Digite o CEP (apenas números)" maxlength="8" required>
                <button type="submit" name="buscar">🔍 Buscar Endereço</button>
            </form>

            <?php
            // Se o botão Buscar foi pressionado, o PHP processa o CEP enviado
            if (isset($_POST['buscar'])) {
                // Remove qualquer caractere que não seja número
                $cep = preg_replace("/[^0-9]/", "", $_POST['cep']);

                // Verifica se o CEP tem 8 números antes de chamar o serviço
                if (strlen($cep) == 8) {
                    // Monta a URL para consultar o ViaCEP
                    $url = "https://viacep.com.br/ws/$cep/json/";
                    $json = file_get_contents($url);
                    $endereco = json_decode($json);

                    // Se o CEP não existir, o serviço retorna erro
                    if (isset($endereco->erro)) {
                        echo "<p style='color:red'>CEP não encontrado!</p>";
                    } else {
                        echo "<div class='resultado'>";
                        echo "<p><strong>Logradouro:</strong> " . $endereco->logradouro . "</p>";
                        echo "<p><strong>Bairro:</strong> " . $endereco->bairro . "</p>";
                        echo "<p><strong>Cidade:</strong> " . $endereco->localidade . " - " . $endereco->uf . "</p>";
                        echo "</div>";
                    }
                }
            }
            ?>
        </section>

        <section>
            <h2>4. Demonstração Completa (Formulário de Cadastro)</h2>
            <p>Veja o exemplo completo desenvolvido na agenda (formulário com auto-preenchimento):</p>
            <a href="cadastro-clientes.php" target="_blank" class="btn-demo">
                <i class="fas fa-external-link-alt"></i> Ver Demo Completa do Formulário
            </a>
        </section>
    </main>

    <footer>
        <p>Apresentação feita por Sérgio - Candidato à vaga na Enlatados Juarez</p>
    </footer>
</body>
</html>