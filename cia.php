<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["txtNome"];
    $valorCompra = (float) $_POST["txtValorCompra"];
    $formaPagamento = $_POST["cmbPag"];
    $desconto = 0;
    // ERRO: cálculo incorreto para boleto e depósito
    if ($formaPagamento == "Cartão de Crédito") {
        $desconto = 0;
        $mensagem = "Olá $nome, sua compra de R$" . number_format($valorCompra, 2, ',', '.') . "foi realizada com cartão de crédito. Não há desconto.";
    } elseif ($formaPagamento == "Boleto") {
        $desconto = $valorCompra * 0.08;
        $valorFinal = $valorCompra - $desconto;
        number_format($valorFinal, 2, ',', '.');
        $mensagem = "Olá $nome, sua compra de R$ " . number_format($valorCompra, 2, ',', '.') . "foi realizada com boleto. 
        Seu desconto é de R$" . number_format($desconto, 2, ',', '.') .  " O valor final é de R$" . number_format($valorFinal, 2, ',', '.') ;
    } elseif ($formaPagamento == "Depósito") {
        $desconto = $valorCompra * 0.1; 
         $valorFinal = $valorCompra - $desconto;
        number_format($valorFinal, 2, ',', '.');
        $mensagem =  "Olá $nome, sua compra de R$ " . number_format($valorCompra, 2, ',', '.') . "foi realizada com depósito. 
        Seu desconto é de R$" . number_format($desconto, 2, ',', '.') .  " O valor final é de R$experiencia" . number_format($valorFinal, 2, ',', '.') ;

    } else {
        $mensagem = "Forma de pagamento inválida.";
    }

    echo "<div class='w3-panel w3-green'>$mensagem</div>";
}
?>