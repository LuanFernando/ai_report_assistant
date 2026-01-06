<?php

/**
 * NOTE: Endpoint criado com intuito de receber os dados em formato JSON,
 * e salvar no diretório /data
 * */ 

header('Content-Type: application/json; charset=utf-8');

$json     = $_POST['json']; # JSON com os dados que serão usados na conversa
$id       = $_POST['id']; # id é a referencia, que será usada para localizar o JSON recebido. Ex: pode ser id_user+datahora
$nameFile = "data{$id}";

file_put_contents("data/$nameFile.json", $json); # Cria o arquivo no diretório com os dados recebidos

$protocolo    = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://";
$url_completa = $protocolo . $_SERVER['HTTP_HOST'];

echo json_encode(array('url' => $url_completa."?id=$nameFile"),true);
return;
