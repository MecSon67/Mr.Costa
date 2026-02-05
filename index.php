<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Início correto da sessão
session_start();
date_default_timezone_set('America/Sao_Paulo');

// 1. Lógica de Login da Mesa (QR Code)
if (isset($_GET['mesa'])) {
    $_SESSION['mesa_ativa'] = $_GET['mesa'];
    header("Location: index.php");
    exit;
}
date_default_timezone_set('America/Sao_Paulo');

// 1. Lógica de Login da Mesa (QR Code)
if (isset($_GET['mesa'])) {
    $_SESSION['mesa_ativa'] = $_GET['mesa'];
    header("Location: index.php");
    exit;
}

// 2. Lógica de Adicionar ao Carrinho
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_carrinho'])) {
    if (!isset($_SESSION['carrinho'])) {
        $_SESSION['carrinho'] = [];
    }
    
    $item = [
        'nome' => $_POST['produto_nome'],
        'preco' => $_POST['produto_preco'],
        'hora' => date('H:i')
    ];
    
    $_SESSION['carrinho'][] = $item;
    
    // Feedback visual simples (opcional: redirecionar para evitar reenvio)
    header("Location: index.php?msg=adicionado");
    exit;
}

// 3. Verifica dados atuais
$mesa_atual = isset($_SESSION['mesa_ativa']) ? $_SESSION['mesa_ativa'] : null;
$carrinho = isset($_SESSION['carrinho']) ? $_SESSION['carrinho'] : [];
$total_itens = count($carrinho);
?>
<?php
if (isset($_GET['limpar']) && $_GET['limpar'] == 'true') {
    unset($_SESSION['carrinho']); // Apaga apenas o carrinho
    // Mantém a mesa ativa!
    header("Location: index.php?msg=pedido_enviado");
    exit;
}
 ?>   

<?php if ($total_itens > 0): ?>
    <div class="cart-float" onclick="abrirCarrinho()">
        <i class="fa-solid fa-receipt"></i>
        <span class="cart-count"><?php echo $total_itens; ?></span>
    </div>
    <?php endif; ?>

    <style>
        .cart-float {
            position: fixed;
            bottom: 20px; right: 20px;
            background: #2ecc71;
            color: white;
            width: 60px; height: 60px;
            border-radius: 50%;
            display: flex;
            justify-content: center; align-items: center;
            font-size: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            cursor: pointer;
            z-index: 9999;
            animation: bounceIn 0.5s;
        }
        .cart-count {
            position: absolute;
            top: -5px; right: -5px;
            background: red;
            font-size: 0.8rem;
            width: 24px; height: 24px;
            border-radius: 50%;
            display: flex; justify-content: center; align-items: center;
            font-weight: bold;
        }
        @keyframes bounceIn {
            from { transform: scale(0); }
            to { transform: scale(1); }
        }
    </style>


<?php

date_default_timezone_set('America/Sao_Paulo');


$dia_hoje = date('1'); // 0 (Domingo) a 6 (Sábado)


$nomes_dias = [
    0 => 'Domingo',
    1 => 'Segunda-feira', 
    2 => 'Terça-feira', 
    3 => 'Quarta-feira', 
    4 => 'Quinta-feira', 
    5 => 'Sexta-feira', 
    6 => 'Sábado'
];


$cardapio_semanal = [
    
    1 => [
        [
            'name' => 'Cardapio',
            'description' => 'Arroz, feijão, bisteca suína, bife a milanesa...',
            'detalhes' =>'Marmitex P,M ou G: 1 guarnição e 1 acompanhamento, 1 e 2, 2 e 3.',
            'price' => '19,00',
            'image' => 'images/Segunda/Cardapio.jpeg' 
        ],
        [
            'name' => 'Promoção: Chopp em Dobro',
            'description' => 'Pediu um, ganhou outro.',
            'detalhes' => 'Chopp pilsen em dobro, horario valido das 16:30 as 19h.',
            'price' => '12,00',
            'image' => 'images/Segunda/Especial1.jpeg'
        ],
        [
            'name' => 'Combo do dia',
            'description' => 'Combo bolinho de costela e Chopp pilsen.',
            'detalhes' => 'Combo do dia, nosso bolinho de costela com molho da casa e uma caneca de chopp pilsen por apenas R$51,99.',
            'price' => '12,00',
            'image' => 'images/Segunda/Especial2.jpeg'
        ],
        [
            'name' => 'Combo casal',
            'description' => 'O pedido para aproveitar com seu par',
            'detalhes' => 'Nossa porção de iscas de peixe e um combo de duas canecas de chopp pilsen.',
            'price' => '55,99',
            'image' => 'images/Segunda/Especial3.jpeg'
        ],
    ],

   
    2 => [
        [
            'name' => 'Cardapio',
            'description' => 'Arroz, tutu de feijão, bisteca suína, ovo frito e couve.',
            'price' => '28,00',
            'image' => 'images/Terça/Cardapio.jpeg' 
        ],
        [
            'name' => 'Promoção: Chopp em Dobro',
            'description' => 'Pediu um, ganhou outro. Válido até as 20h.',
            'price' => '12,00',
            'image' => 'images/Terça/Especial1.jpeg'
        ],
        [
            'name' => 'Promoção: Chopp em Dobro',
            'description' => 'Pediu um, ganhou outro. Válido até as 20h.',
            'price' => '12,00',
            'image' => 'images/Terça/Especial2.jpeg'
        ],
        [
            'name' => 'Promoção: Chopp em Dobro',
            'description' => 'Pediu um, ganhou outro. Válido até as 20h.',
            'price' => '12,00',
            'image' => 'images/Terça/Especial3.jpeg'
        ],
        [
            'name' => 'Promoção: Chopp em Dobro',
            'description' => 'Pediu um, ganhou outro. Válido até as 20h.',
            'price' => '12,00',
            'image' => 'images/Terça/Especial4.jpeg'
        ],
    ],

    
    4 => [
        [
            'name' => 'Cardapio',
            'description' => 'Arroz, tutu de feijão, bisteca suína, ovo frito e couve.',
            'price' => '28,00',
            'image' => 'images/Quinta/Cardapio.jpeg' 
        ],
        [
            'name' => 'Promoção: Chopp em Dobro',
            'description' => 'Pediu um, ganhou outro. Válido até as 20h.',
            'price' => '12,00',
            'image' => 'images/Quinta/Especial (1).jpeg'
        ],
        [
            'name' => 'Promoção: Chopp em Dobro',
            'description' => 'Pediu um, ganhou outro. Válido até as 20h.',
            'price' => '12,00',
            'image' => 'images/Quinta/Especial (2).jpeg'
        ],
        [
            'name' => 'Promoção: Chopp em Dobro',
            'description' => 'Pediu um, ganhou outro. Válido até as 20h.',
            'price' => '12,00',
            'image' => 'images/Quinta/Especial (3).jpeg'
        ],
    ],

    5 => [
        [
            'name' => 'Cardapio',
            'description' => 'Arroz, tutu de feijão, bisteca suína, ovo frito e couve.',
            'price' => '28,00',
            'image' => 'images/Sexta/Cardapio.jpeg' 
        ],
        [
            'name' => 'Promoção: Chopp em Dobro',
            'description' => 'Pediu um, ganhou outro. Válido até as 20h.',
            'price' => '12,00',
            'image' => 'images/Sexta/Especial (1).jpeg'
        ],
        [
            'name' => 'Promoção: Chopp em Dobro',
            'description' => 'Pediu um, ganhou outro. Válido até as 20h.',
            'price' => '12,00',
            'image' => 'images/Sexta/Especial (2).jpeg'
        ],
        [
            'name' => 'Promoção: Chopp em Dobro',
            'description' => 'Pediu um, ganhou outro. Válido até as 20h.',
            'price' => '12,00',
            'image' => 'images/Sexta/Especial (3).jpeg'
        ],
    ],

    6 => [
        [
            'name' => 'Cardapio',
            'description' => 'Arroz, tutu de feijão, bisteca suína, ovo frito e couve.',
            'price' => '28,00',
            'image' => 'images/Sexta/Cardapio.jpeg' 
        ],
        [
            'name' => 'Promoção: Chopp em Dobro',
            'description' => 'Pediu um, ganhou outro. Válido até as 20h.',
            'price' => '12,00',
            'image' => 'images/Sexta/Especial (1).jpeg'
        ],
        [
            'name' => 'Promoção: Chopp em Dobro',
            'description' => 'Pediu um, ganhou outro. Válido até as 20h.',
            'price' => '12,00',
            'image' => 'images/Sexta/Especial (2).jpeg'
        ],
    ],
];




if (isset($cardapio_semanal[$dia_hoje])) {
    $specials_items = $cardapio_semanal[$dia_hoje];
    $titulo_especial = "Especiais de " . $nomes_dias[$dia_hoje];
} else {
    
    $specials_items = [
        [
            'name' => 'Sugestão do Chef',
            'description' => 'Pergunte ao garçom sobre o prato do dia!',
            'price' => 'A consultar',
            'image' => 'images/Logo.jpg'
        ]
    ];
    $titulo_especial = "Sugestões do Dia";
}       



$menu_items = [
    [
        'name' => 'Batata Mr. Costa',
        'description' => 'Porção generosa de batatas fritas com cheddar e bacon.',
        'detalhes' => 'Porção de 500g de batatas fritas com cheddar da casa e uma generosa mistura de bacon.',
        
        'category' => 'porcoes',
        'price' => '35,00',
        'image' => 'images/Fritas.jpg'
    ],
    [
        'name' => 'Lanche de Costela',
        'description' => 'Nosso lanche de costela no pão frances',
        'detalhes' => 'Pão frances crocante do dia, 200g de costela suculenta, temperos especiais e salada para manter saudavel',
        'category' => 'lanches',
        'price' => '42,00',
        'image' => 'images/Lanche.jpg'
    ],

    [
        'name' => 'IPA Mr. Costa',
        'description' => 'Cerveja Clássica IPA',
        'detalhes' => 'Cerveja lupulada com toque citricos de maracuja e parte da amargura de um chopp.',
        'category' => 'bebidas',
        'price' => '18,00',
        'image' => 'images/IPA.jpg', 
        
        'ibu' => 45,            
        'abv' => 6.5,           
        'status' => 'cheio',    
        'style_color' => '#f1c40f' 
    ],

    
    [
        'name' => 'Black Stout',
        'description' => 'Cerveja escura com notas de café e chocolate.',
        'detalhes' =>'',
        'category' => 'bebidas',
        'price' => '22,00',
        'image' => 'images/Black.webp',
        
        'ibu' => 30,
        'abv' => 8.0,
        'status' => 'fim',      
        'style_color' => '#000000' 
    ],


    [
        'name' => 'Batata Mr. Costa',
        'description' => 'A clássica batata com cheddar e bacon.',
        'category' => 'porcoes',
        'price' => '35,00',
        'image' => 'images/Fritas.jpg'
    ]
];
?>
<?php

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio - Mr. Costa Bar & Chopperia</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<body>

    <header class="main-header">
    <div class="header-container">
    <img src="" alt="" class="logo">
    
    <?php if ($mesa_atual): ?>
        <div class="btn-mesa-ativa">
            <i class="fa-solid fa-chair"></i> Mesa <?php echo htmlspecialchars($mesa_atual); ?>
        </div>
    <?php else: ?>
        <a href="#" onclick="abrirScanner(event)" class="btn-login-topo">
            <i class="fa-solid fa-qrcode"></i> Abrir Mesa
        </a>
    <?php endif; ?>
</div>
</header>

 <main class="container">

    <section style="margin-bottom: 60px;"> <h1>Especiais do Dia</h1>
        
        <div class="menu-grid">
            
            <?php
            
            foreach ($specials_items as $item):
            ?>
            
                <article class="menu-item" 
    style="border-left-color: <?php echo $item['style_color'] ?? 'transparent'; ?>;">
    
    <img 
        src="<?php echo htmlspecialchars($item['image']); ?>" 
        alt="<?php echo htmlspecialchars($item['name']); ?>" 
        class="item-image"
        style="cursor: pointer;"
        onclick="abrirModal(
        '<?php echo $item['image']; ?>', 
        '<?php echo addslashes($item['name']); ?>', 
        '<?php echo addslashes($item['detalhes'] ?? $item['description']); ?>', 
        '<?php echo $item['price']; ?>',
        '<?php echo $item['ibu'] ?? ''; ?>',
        '<?php echo $item['abv'] ?? ''; ?>'
    )"
    >
    
    <div class="item-content">
        <h3 onclick="..." style="cursor: pointer;">
            
            <?php if (isset($item['status'])): ?>
                <span class="status-dot status-<?php echo $item['status']; ?>" 
                      title="Nível do Barril"></span>
            <?php endif; ?>

            <?php echo htmlspecialchars($item['name']); ?>
        </h3>

        <?php if (isset($item['ibu']) || isset($item['abv'])): ?>
            <div class="tech-badges">
                <?php if (isset($item['ibu'])): ?>
                    <span class="badge badge-ibu">IBU: <?php echo $item['ibu']; ?></span>
                <?php endif; ?>
                
                <?php if (isset($item['abv'])): ?>
                    <span class="badge badge-abv">ABV: <?php echo $item['abv']; ?>%</span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <p><?php echo htmlspecialchars($item['description']); ?></p>
        <span class="price">R$ <?php echo htmlspecialchars($item['price']); ?></span>
        </div>
        </article>

            <?php endforeach; ?>
            
        </div>
    </section>


    <section>
    <h1>Nosso Cardápio Completo</h1>
    
        <div class="filter-container">
        <button class="filter-btn active" onclick="filtrar('todos', this)">
            <i class="fa-solid fa-list"></i> Todos
        </button>
        
        <button class="filter-btn" onclick="filtrar('porcoes', this)">
            <i class="fa-solid fa-bacon"></i> Porções
        </button>
        
        <button class="filter-btn" onclick="filtrar('lanches', this)">
            <i class="fa-solid fa-burger"></i> Lanches
        </button>
        
        <button class="filter-btn" onclick="filtrar('pratos', this)">
            <i class="fa-solid fa-utensils"></i> Pratos
        </button>
        
        <button class="filter-btn" onclick="filtrar('bebidas', this)">
            <i class="fa-solid fa-beer-mug-empty"></i> Bebidas
        </button>
    </div>

    <div class="menu-grid" id="gridCardapio">
        
        <?php foreach ($menu_items as $item): ?>
            
            <article class="menu-item" 
                data-category="<?php echo $item['category']; ?>"
                style="border-left-color: <?php echo $item['style_color'] ?? 'transparent'; ?>;">
                
                <img 
                    src="<?php echo htmlspecialchars($item['image']); ?>" 
                    alt="<?php echo htmlspecialchars($item['name']); ?>" 
                    class="item-image"
                    style="cursor: pointer;"
                    onclick="abrirModal(
                    '<?php echo $item['image']; ?>', 
                    '<?php echo addslashes($item['name']); ?>', 
                    '<?php echo addslashes($item['detalhes'] ?? $item['description']); ?>', 
                    '<?php echo $item['price']; ?>',
                    '<?php echo $item['ibu'] ?? ''; ?>',
                    '<?php echo $item['abv'] ?? ''; ?>'
                    )"
                >
                
                <div class="item-content">
                    <h3 onclick="abrirModal(
                    '<?php echo $item['image']; ?>', 
                    '<?php echo addslashes($item['name']); ?>', 
                    '<?php echo addslashes($item['detalhes'] ?? $item['description']); ?>', 
                    '<?php echo $item['price']; ?>',
                    '<?php echo $item['ibu'] ?? ''; ?>',
                    '<?php echo $item['abv'] ?? ''; ?>'
                )" style="cursor: pointer;">
                        
                        <?php if (isset($item['status'])): ?>
                            <span class="status-dot status-<?php echo $item['status']; ?>" title="Status do Barril"></span>
                        <?php endif; ?>

                        <?php echo htmlspecialchars($item['name']); ?>
                    </h3>

                    <?php if (isset($item['ibu']) || isset($item['abv'])): ?>
                        <div class="tech-badges">
                            <?php if (isset($item['ibu'])): ?>
                                <span class="badge badge-ibu">IBU: <?php echo $item['ibu']; ?></span>
                            <?php endif; ?>
                            
                            <?php if (isset($item['abv'])): ?>
                                <span class="badge badge-abv">ABV: <?php echo $item['abv']; ?>%</span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <p><?php echo htmlspecialchars($item['description']); ?></p>
                    <span class="price">R$ <?php echo htmlspecialchars($item['price']); ?></span>
                </div>

            </article>

        <?php endforeach; ?>
        
    </div>

 </section>

</main>

    <section class="location-section">
    <div class="location-container">
        
        <div class="info-box">
            <h2>Vem pro Mr. Costa!</h2>
            <ul class="contact-list">
                <li>
                    <i class="fa-solid fa-location-dot"></i>
                    <span>Av. Manoel Conceição, 814 - Vila Rezende<br>Piracicaba - SP</span>
                </li>
                <li>
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>(19) 99999-9999</span>
                </li>
                <li>
                    <i class="fa-regular fa-clock"></i>
                    <span>Terça a Domingo: 18h às 00h</span>
                </li>
            </ul>
        </div>

        <div class="map-box">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3680.511290553566!2d-47.662825824695595!3d-22.709229879394634!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94c63100377eea93%3A0x50f85f57843fd5c6!2sMr%20Costa%20Bar%20e%20Chopperia!5e0!3m2!1spt-BR!2sbr!4v1763921827526!5m2!1spt-BR!2sbr" width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

    </div>
</section>

    <footer class="main-footer">
        <p>Mr. Costa Bar & Chopperia - Todos os direitos reservados.</p>
    </footer>

    <script src="script.js"></script>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<div id="modalScannerOverlay" class="scanner-overlay" style="display: none;">
    <div class="scanner-box">
        <button class="btn-fechar-scanner" onclick="fecharScanner()">X</button>
        <h3>Aponte para o QR Code da Mesa</h3>
        <div id="reader" style="width: 100%;"></div>
    </div>
</div>

<script>
    function abrirScanner(e) {
        e.preventDefault(); 
        document.getElementById('modalScannerOverlay').style.display = 'flex';

        const html5QrCode = new Html5Qrcode("reader");
        
        const config = { fps: 10, qrbox: { width: 250, height: 250 } };
        
        
        html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess);
    }

    function onScanSuccess(decodedText, decodedResult) {
        
        window.location.href = "index.php?mesa=" + decodedText;
    }

    function fecharScanner() {
        document.getElementById('modalScannerOverlay').style.display = 'none';
       
        location.reload(); 
    }
</script>

<div id="modalProduto" class="modal-overlay" style="display: none;" onclick="fecharModal(event)">
    <div class="modal-content" onclick="event.stopPropagation()">
        <span class="close-btn" onclick="fecharModal(event)">&times;</span>
        
        <div class="modal-body">
            <div class="modal-img-wrapper">
                <img id="modalImg" src="" alt="Produto">
            </div>

            <div class="modal-info">
                <h2 id="modalNome">Nome do Produto</h2>
                
                <div id="modalBadges" class="tech-badges" style="display:none;">
                    <span id="modalIBU" class="badge badge-ibu"></span>
                    <span id="modalABV" class="badge badge-abv"></span>
                </div>

                <p id="modalDesc">Descrição detalhada do produto...</p>
                
                <div class="modal-footer-action">
                    <span class="price-big" id="modalPreco">R$ 00,00</span>
                    
                    <form method="POST" action="index.php">
                        <input type="hidden" name="produto_nome" id="inputNome">
                        <input type="hidden" name="produto_preco" id="inputPreco">
                        <button type="submit" name="add_carrinho" class="btn-add-cart">
                            <i class="fa-solid fa-plus"></i> Pedir
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    
    function fecharModal(e) {
        if (e) e.preventDefault();
        document.getElementById('modalProduto').style.display = 'none';
    }

    
    const originalAbrirModal = abrirModal; 
    abrirModal = function(imagem, nome, descricao, preco, ibu, abv) {
        
        originalAbrirModal(imagem, nome, descricao, preco, ibu, abv);
        
        
        document.getElementById('inputNome').value = nome;
        document.getElementById('inputPreco').value = preco;
    }
</script>

<div id="modalCarrinho" class="modal-overlay" style="display: none;" onclick="fecharCarrinho(event)">
    <div class="modal-content" onclick="event.stopPropagation()">
        <span class="close-btn" onclick="fecharCarrinho(event)">&times;</span>
        
        <div class="modal-header">
            <h2><i class="fa-solid fa-receipt"></i> Sua Comanda (Mesa <?php echo $mesa_atual ?? '?'; ?>)</h2>
        </div>

        <div class="cart-items-list">
            <?php 
            $total_conta = 0;
            if (empty($carrinho)): ?>
                <p style="text-align:center; padding:20px;">Nenhum item adicionado ainda.</p>
            <?php else: ?>
                <ul>
                    <?php foreach($carrinho as $index => $item): 
                        // Limpeza do preço para somar (troca vírgula por ponto)
                        $preco_clean = floatval(str_replace(',', '.', str_replace('R$ ', '', $item['preco'])));
                        $total_conta += $preco_clean;
                    ?>
                        <li class="cart-item">
                            <div class="cart-info">
                                <strong><?php echo $item['nome']; ?></strong>
                                <span>R$ <?php echo $item['preco']; ?></span>
                            </div>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="remove_index" value="<?php echo $index; ?>">
                                <button type="submit" class="btn-remove"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="cart-footer">
            <div class="total-row">
                <span>Total:</span>
                <span class="total-price">R$ <?php echo number_format($total_conta, 2, ',', '.'); ?></span>
            </div>
            
            <?php if (!empty($carrinho)): ?>
                <button onclick="enviarPedidoWhatsApp()" class="btn-finish">
                    <i class="fa-brands fa-whatsapp"></i> Enviar Pedido
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function abrirCarrinho() {
        document.getElementById('modalCarrinho').style.display = 'flex';
    }

    function fecharCarrinho(e) {
        if (e) e.preventDefault();
        document.getElementById('modalCarrinho').style.display = 'none';
    }

    function enviarPedidoWhatsApp() {
        const telefone = "5519999999999"; // Seu número
        let mesa = "<?php echo $mesa_atual ?? 'Balcão'; ?>";
        
        // ... (lógica de montar o texto igual antes) ...
        let texto = `*NOVO PEDIDO - MESA ${mesa}* \n\n`;
        const itens = document.querySelectorAll('.cart-item');
        itens.forEach(item => {
            const nome = item.querySelector('strong').innerText;
            const preco = item.querySelector('span').innerText;
            texto += `- ${nome} (${preco})\n`;
        });
        const total = document.querySelector('.total-price').innerText;
        texto += `\n*Total: ${total}*`;

        const link = `https://wa.me/${telefone}?text=${encodeURIComponent(texto)}`;
        
        // 1. Abre o WhatsApp em nova aba
        window.open(link, '_blank');
        
        // 2. O Pulo do Gato: Espera 1 segundo e limpa o carrinho no site
        setTimeout(function() {
            window.location.href = 'index.php?limpar=true';
        }, 1000); 
    }
</script>
</body>
</html>