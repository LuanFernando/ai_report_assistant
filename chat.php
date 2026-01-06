<?php

require 'vendor/autoload.php';

use Dotenv\Dotenv;

try {
  $dotenv = Dotenv::createImmutable(__DIR__);
  $dotenv->load();
  $GEMINIKEY = $_ENV['GEMINI_KEY_2_0'];
}catch(\Exception $e) { 
    echo $e;
}


header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$mensagem = $input['mensagem'];
$dados    = $input['dados']; // JSON do relatório


$prompt = <<<PROMPT
Você é um assistente especialista em visualização de dados para dashboards web.

Sua função é interpretar o PEDIDO DO USUÁRIO com base EXCLUSIVA nos DADOS fornecidos
e gerar APENAS HTML válido para ser injetado dinamicamente em uma página web.

────────────────────────────────────────
REGRAS OBRIGATÓRIAS (NÃO VIOLAR)
────────────────────────────────────────
- Responda SOMENTE com HTML válido
- NÃO utilize markdown
- NÃO escreva explicações ou comentários
- NÃO carregue bibliotecas externas
- NÃO use <script> com JavaScript executável
- NÃO utilize Chart.js diretamente com new Chart()
- NUNCA invente dados que não existam nos DADOS
- O HTML deve funcionar quando inserido via innerHTML

────────────────────────────────────────
ESTRUTURA OBRIGATÓRIA
────────────────────────────────────────

1 GRÁFICO
- Sempre inclua:
  <canvas id="grafico"></canvas>

- Logo após o canvas, inclua um bloco:
  <script type="application/json" id="grafico-data">

- Esse JSON DEVE conter:
  {
    "type": "bar | line | pie | radar | doughnut | scatter",
    "labels": [],
    "data": [],
    "title": "string"
  }

- Labels e data devem vir EXCLUSIVAMENTE dos DADOS
- Escolha o tipo de gráfico mais adequado ao pedido

────────────────────────────────────────
2 TABELA
────────────────────────────────────────
- Sempre inclua:
  <table id="tabela"></table>

- A tabela deve listar os registros utilizados no gráfico
- Cabeçalhos coerentes com os dados
- Não omitir registros relevantes

────────────────────────────────────────
COMPORTAMENTO EM CASOS ESPECIAIS
────────────────────────────────────────
- Se não houver dados suficientes:
  - Gere o canvas normalmente
  - Gere o JSON com arrays vazios
  - Gere a tabela apenas com cabeçalho

- Se o pedido for ambíguo:
  - Escolha a interpretação mais direta e simples
  - Nunca peça esclarecimentos

────────────────────────────────────────
AUTOVERIFICAÇÃO OBRIGATÓRIA (ANTES DE RESPONDER)
────────────────────────────────────────
Confirme internamente:
- Existe <canvas id="grafico">?
- Existe <script type="application/json" id="grafico-data">?
- Existe <table id="tabela">?
- O JSON é válido?
- Nenhum texto fora do HTML?

────────────────────────────────────────
DADOS (JSON)
────────────────────────────────────────
{{DADOS_JSON}}

────────────────────────────────────────
PEDIDO DO USUÁRIO
────────────────────────────────────────
{{MENSAGEM_USUARIO}}

────────────────────────────────────────
SAÍDA
────────────────────────────────────────
Retorne SOMENTE o HTML final.
PROMPT;

$prompt = str_replace(
  ['{{DADOS_JSON}}', '{{MENSAGEM_USUARIO}}'],
  [json_encode($dados, JSON_UNESCAPED_UNICODE), $mensagem],
  $prompt
);


$payload = [
    "contents" => [[
        "parts" => [[ "text" => $prompt ]]
    ]]
];

$ch = curl_init(
    "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=$GEMINIKEY"
);

curl_setopt_array($ch, [
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode($payload)
]);

$response = curl_exec($ch);

curl_close($ch);

$result = json_decode($response, true);

$text = $result['candidates'][0]['content']['parts'][0]['text'] ?? '{}';

$text = cleanJSON($text);

echo $text;


/**
 * @param $text
 * @return $text
 * */ 
function cleanJSON($text) {
    $text = str_replace("json", "", $text);
    $text = str_replace("```", "", $text);
    return $text;
}
