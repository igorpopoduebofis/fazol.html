<?php
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $host = "sql211.infinityfree.com";
    $usuario = "if0_40240829";
    $senha = "21232119M";
    $banco = "if0_40240829_Proz";
    
    try {
        $conn = new mysqli($host, $usuario, $senha, $banco);    
        $conn->set_charset('utfm8mb4');
    } catch (mysqli_sql_exception $e) {
      die('Erro ao conectar ao banco de dados.'. $e ->getMessage());
    }
    
?>