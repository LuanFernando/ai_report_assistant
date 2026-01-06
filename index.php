<?php

$id = $_GET['id'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AI report assistant</title>
    <link rel="stylesheet" href="css/style.css?v=1.3">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/exceljs/dist/exceljs.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>


</head>
<body>

<div id="loader">
  <div class="spinner"></div>
  <span>Carregando assistente de relatórios...</span>
</div>

<div class="container">
    <!-- LADO ESQUERDO -->
    <section class="dashboard">
        
        <div id="sandbox">
            <!-- <h2 id="titulo"></h2> -->
            <h1 style="font-weight:600;">Interaja com os dados da sua empresa usando IA.</h1>
            <label style="opacity:.7;">Utilizando linguagem natural, e solicite relatórios e gráficos dos dados carregados.</label>

<div class="exemplos">
  <button class="item" onclick="setPrompt(this)">
    📊 Apresente um gráfico de pizza
  </button>
  <button class="item" onclick="setPrompt(this)">
    📅 Mostre Janeiro e Abril em colunas
  </button>
  <button class="item" onclick="setPrompt(this)">
    🔽 Ordene a receita do maior para o menor
  </button>
</div>

        </div>

        <div class="acoes" style="display:none;">
            <button onclick="exportarPDF()" class="btnPdf">Exportar PDF</button>
            <button onclick="exportarExcel()" class="btnExcel">Exportar Excel</button>
        </div>
    </section>

    <!-- LADO DIREITO -->
    <section class="chat">
        <div class="document">
            <input type="hidden" name="id" id="id" value="<?php echo $id;?>">
            <h3>Assistente de Relatórios com (IA)</h3>
            <a href="document.php" target="_blank">API</a>
        </div>

        <div id="mensagens"></div>

        <div class="chat-input">
  <input 
    type="text" 
    id="entrada" 
    placeholder="Digite sua solicitação… Ex: gráfico de pizza por mês"
    onkeydown="enviarMensagem(event)"
  />
  <button onclick="enviarMensagemButton()">
    ➤
  </button>
</div>

    </section>
</div>

<script src="js/loader.js"></script>
<script src="js/app.js"></script>
<script src="js/chat.js"></script>
<script src="js/export.js"></script>


</body>
</html>
