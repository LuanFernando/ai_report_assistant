<?php

/**
 * NOTE: Responsavel por receber o id e localizar qual JSON deve ser carregado para a conversa
 * */ 
header('Content-Type: application/json');

$id   = $_GET['id'];
$json = file_get_contents("data/{$id}.json");
echo $json;
