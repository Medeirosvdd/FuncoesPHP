<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafio 3 - Funções em PHP</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            background-color: #f8f9fa;
            color: #212529;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        h1 {
            background-color: #68F7BB;
            color: white;
            padding: 20px;
            margin: 0;
            text-align: center;
        }

        .exercicio {
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
        }

        .exercicio:last-child {
            border-bottom: none;
        }

        .exercicio h3 {
            margin-top: 0;
            color: #76D6AD;
            border-bottom: 2px solid #00FF97;
            padding-bottom: 5px;
        }

        .resultado {
            background-color: #e9f5ff;
            border: 1px solid #b3d7ff;
            padding: 10px 15px;
            border-radius: 4px;
            margin-top: 10px;
        }

        .resultado strong {
            color: #76D6AD;
        }

        pre {
            background: #f1f1f1;
            padding: 10px;
            border-radius: 5px;
            overflow-x: auto;
        }

        footer {
            background: #00FF97;
            text-align: center;
            padding: 10px;
            color: #FFFFFF;
        }

        footer img {
            width: 24px;
            height: auto;
        }

        footer a {
            color: #00F5FF;
            text-decoration: none;
            margin: 0 5px;
        }

        footer a:hover {
            color: #FFFFFF;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Desafio 3: Funções Essenciais em PHP ⚙️</h1>

        <?php
        // ------------------------------ STRINGS ------------------------------
        echo "<div class='exercicio'><h3>Funções de Strings</h3>";

        $texto = "Olá, mundo!";
        $frase = "Eu gosto de maçã.";
        $email = "contato@exemplo.com";
        $nome = "joão";
        $entrada = "   olá   ";
        $data = "29-10-2025";
        $array = ["Maçã", "Banana", "Laranja"];
        $frase2 = "O gato subiu no telhado.";

        echo "<pre>";
        echo 'strlen: ' . strlen($texto) . "\n";
        echo 'str_replace: ' . str_replace("maçã", "banana", $frase) . "\n";
        echo 'substr (domínio): ' . substr($email, 8) . "\n";
        echo 'substr (usuário): ' . substr($email, 0, 7) . "\n";
        echo 'strtolower: ' . strtolower("Isso É Um TESTE") . "\n";
        echo 'strtoupper: ' . strtoupper("Isso É Um TESTE") . "\n";
        echo 'ucfirst: ' . ucfirst($nome) . "\n";
        echo 'trim: "' . trim($entrada) . "\"\n";
        $partes = explode("-", $data);
        echo 'explode: ' . $partes[0] . "/" . $partes[1] . "/" . $partes[2] . "\n";
        echo 'implode: ' . implode(", ", $array) . "\n";
        $pos = strpos($frase2, "gato");
        echo $pos !== false ? "strpos: gato encontrado na posição $pos\n" : "strpos: não encontrado\n";
        echo 'sprintf: ' . sprintf("O nome dela é %s e ela tem %d anos.", "Maria", 30);
        echo "</pre></div>";

        // ------------------------------ NÚMEROS ------------------------------
        echo "<div class='exercicio'><h3>Funções Numéricas e Matemáticas</h3>";

        $preco = 1250.75;
        echo "<pre>";
        echo 'number_format: ' . number_format($preco, 2, ',', '.') . "\n";
        echo 'round (4.7): ' . round(4.7) . "\n";
        echo 'ceil (4.3): ' . ceil(4.3) . "\n";
        echo 'floor (4.7): ' . floor(4.7) . "\n";
        echo 'abs (-15): ' . abs(-15) . "\n";
        echo 'mt_rand (1,10): ' . mt_rand(1, 10) . "\n";
        echo 'max(5,10,2,8): ' . max(5, 10, 2, 8) . "\n";
        echo 'min(5,10,2,8): ' . min(5, 10, 2, 8) . "\n";
        echo 'pow(2,3): ' . pow(2, 3) . "\n";
        echo 'sqrt(100): ' . sqrt(100);
        echo "</pre></div>";

        // ------------------------------ VERIFICAÇÃO DE TIPOS ------------------------------
        echo "<div class='exercicio'><h3>Funções de Verificação de Tipo</h3>";
        echo "<pre>";
        var_dump(is_numeric("123.45"));
        var_dump(is_int(123));
        var_dump(is_float(123.45));
        echo "</pre></div>";

        // ------------------------------ ARRAYS ------------------------------
        echo "<div class='exercicio'><h3>Funções Essenciais de Array</h3>";
        $frutas = ["Maçã", "Banana", "Laranja"];
        $lista = ["Arroz", "Feijão"];
        $capitais = ["Brasil" => "Brasília", "Portugal" => "Lisboa"];

        echo "<pre>";
        echo 'count: ' . count($frutas) . "\n";
        array_push($lista, "Macarrão", "Óleo");
        print_r($lista);
        array_pop($lista);
        print_r($lista);
        echo "array_shift: " . array_shift($frutas) . "\n";
        print_r($frutas);
        echo array_key_exists('Brasil', $capitais) ? "array_key_exists: existe\n" : "não existe\n";
        echo in_array('Lisboa', $capitais) ? "in_array: valor encontrado\n" : "não encontrado\n";
        $merge = array_merge(["a", "b"], ["c", "d"]);
        print_r($merge);
        print_r(array_keys($capitais));
        print_r(array_values($capitais));
        echo "</pre></div>";

        // ------------------------------ DATAS ------------------------------
        echo "<div class='exercicio'><h3>Funções de Data e Hora (DateTime)</h3>";

        $agora = new DateTime();
        $natal = new DateTime('2025-12-25');
        $data_nascimento = new DateTime('1990-05-15');
        $intervalo = $agora->diff($data_nascimento);
        $data_string = '20/03/2026';
        $data_obj = DateTime::createFromFormat('d/m/Y', $data_string);

        echo "<pre>";
        echo "Agora: " . $agora->format('d/m/Y H:i:s') . "\n";
        echo "Natal: " . $natal->format('d/m/Y') . "\n";
        echo "Idade aproximada: " . $intervalo->y . " anos\n";
        echo "Ano da data criada: " . $data_obj->format('Y') . "\n";
        echo "</pre></div>";

        // ------------------------------ EXEMPLO COMPLETO ------------------------------
        echo "<div class='exercicio'><h3>Exemplo Real: Processamento e Relatório de Cliente</h3>";

        $dados_brutos = [
            'nome' => '   josé da silva   ',
            'email' => 'JOSE.SILVA@EMAIL.COM',
            'nasc' => '15/05/1990',
            'compras' => '120.50, 80.00, 15.75, 250.00, 99.90'
        ];

        $nome_limpo = trim($dados_brutos['nome']);
        $nome_formatado = ucwords(strtolower($nome_limpo));
        $email_limpo = strtolower($dados_brutos['email']);
        $compras_array = explode(',', $dados_brutos['compras']);

        $hoje = new DateTime();
        $data_nasc = DateTime::createFromFormat('d/m/Y', $dados_brutos['nasc']);
        $idade = $hoje->diff($data_nasc)->y;

        $total = count($compras_array);
        $soma = array_sum($compras_array);
        $maior = max($compras_array);
        $menor = min($compras_array);
        $media = round($soma / $total, 2);

        echo "<div class='resultado'><strong>Relatório Gerado em " . $hoje->format('d/m/Y H:i:s') . "</strong><br><br>";
        echo sprintf("Nome: %s<br>E-mail: %s<br>Idade: %d anos<br>", $nome_formatado, $email_limpo, $idade);
        echo "<hr>";
        echo "Total de pedidos: $total<br>";
        echo "Valor total gasto: R$ " . number_format($soma, 2, ',', '.') . "<br>";
        echo "Média por pedido: R$ " . number_format($media, 2, ',', '.') . "<br>";
        echo "Maior compra: R$ " . number_format($maior, 2, ',', '.') . "<br>";
        echo "Menor compra: R$ " . number_format($menor, 2, ',', '.') . "</div>";
        echo "</div>";
        ?>

        <footer>
            <p>&copy; 2025 Medeiros | Todos os direitos reservados.</p>
            <p>Desenvolvido para a materia de Programação Web II</p>
            <a href="https://github.com/Medeirosvdd"> <img src="https://images.seeklogo.com/logo-png/50/2/github-icon-logo-png_seeklogo-503247.png" alt=""></a>
            <a href="https://www.instagram.com/ft_medeiros?igsh=cDN0cGE5MDhiNnY1"> <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a5/Instagram_icon.png/1200px-Instagram_icon.png" alt=""></a>
            <a href="https://www.ulbra.br/sao-lucas"> <img src="https://images.seeklogo.com/logo-png/14/3/ulbra-logo-png_seeklogo-144519.png" alt=""></a>
        </footer>
    </div>

</body>

</html>