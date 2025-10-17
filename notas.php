<?php
// ================================
// 1️⃣ Configuração e Definição de Variáveis
// ================================
date_default_timezone_set('America/Sao_Paulo'); // Define o fuso horário

$arquivo_dados = "registros.txt"; // Arquivo de armazenamento
$mensagem_status = ""; // Mensagem de retorno ao usuário

// ================================
// 2️⃣ Coleta e Validação dos Dados do Formulário (POST)
// ================================
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["salvar_registro"])) {
    
    // Filtragem e higienização dos dados
    $nome_usuario = filter_input(INPUT_POST, "nome_usuario", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $nota = filter_input(INPUT_POST, "nota", FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $data_coletada = filter_input(INPUT_POST, "data_coletada", FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    // Criação da data e hora exatas do envio
    $data_envio = date("d/m/Y H:i:s");

    // Validação dos campos obrigatórios
    if (!empty($nome_usuario) && !empty($nota) && !empty($data_coletada)) {

        // ================================
        // 3️⃣ Armazenamento de Dados no Arquivo de Texto
        // ================================
        $linha = "$data_coletada | $nota | $nome_usuario | $data_envio" . PHP_EOL;

        if (file_put_contents($arquivo_dados, $linha, FILE_APPEND)) {
            $mensagem_status = "<p style='color:green;'>✅ Registro salvo com sucesso!</p>";
        } else {
            $mensagem_status = "<p style='color:red;'>❌ Erro ao salvar o registro.</p>";
        }
    } else {
        $mensagem_status = "<p style='color:red;'>⚠️ Preencha todos os campos obrigatórios.</p>";
    }
}

// ================================
// 5️⃣ Leitura e Visualização dos Registros (Função)
// ================================
function exibirDados($arquivo_dados) {
    if (file_exists($arquivo_dados)) {
        $linhas = file($arquivo_dados, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if (count($linhas) > 0) {
            echo "<h3>📋 Registros Salvos</h3>";
            echo "<table border='1' cellpadding='6' cellspacing='0'>";
            echo "<tr style='background:#ddd;'>
                    <th>Data da Coleta</th>
                    <th>Nota</th>
                    <th>Usuário</th>
                    <th>Data de Envio</th>
                  </tr>";

            foreach ($linhas as $linha) {
                $dados = explode(" | ", $linha);
                echo "<tr>";
                foreach ($dados as $dado) {
                    echo "<td>" . htmlspecialchars(trim($dado)) . "</td>";
                }
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>Nenhum registro encontrado.</p>";
        }
    } else {
        echo "<p>O arquivo de registros ainda não existe.</p>";
    }
}
?>

<!-- ================================
4️⃣ Exibição do Formulário HTML e Ações
================================ -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Registro de Dados</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
        form { background: #fff; padding: 20px; border-radius: 10px; width: 350px; box-shadow: 0 0 10px #ccc; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, button { width: 100%; padding: 8px; margin-top: 5px; }
        table { margin-top: 30px; border-collapse: collapse; width: 80%; }
        th, td { text-align: left; }
    </style>
</head>
<body>

    <h2>🗂️ Formulário de Registro</h2>

    <form method="post">
        <label for="data_coletada">Data da Coleta:</label>
        <input type="date" name="data_coletada" required>

        <label for="nota">Nota:</label>
        <input type="number" step="0.1" name="nota" required>

        <label for="nome_usuario">Nome do Usuário:</label>
        <input type="text" name="nome_usuario" required>

        <button type="submit" name="salvar_registro">💾 Salvar Registro</button>
        <button type="submit" name="mostrar_dados">📄 Mostrar Todos os Dados Salvos</button>
    </form>

    <!-- Mensagem de status -->
    <?php echo $mensagem_status; ?>

    <!-- Exibição dos dados, se solicitado -->
    <?php
    if (isset($_POST["mostrar_dados"])) {
        exibirDados($arquivo_dados);
    }
    ?>

</body>
</html>
