<?php
// Inicia a sessão para guardar os dados do usuário
session_start();

// Se o usuário escaneou um QR Code (ex: site.com/index.php?mesa=10)
if (isset($_GET['mesa'])) {
    $_SESSION['mesa_ativa'] = $_GET['mesa'];
    // Redireciona para limpar a URL (remove o ?mesa=10)
    header("Location: index.php");
    exit;
}

// Verifica se já existe uma mesa na sessão
$mesa_atual = isset($_SESSION['mesa_ativa']) ? $_SESSION['mesa_ativa'] : null;

date_default_timezone_set('America/Sao_Paulo');
?>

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
            'description' => 'Arroz, tutu de feijão, bisteca suína, ovo frito e couve.',
            'price' => '28,00',
            'image' => 'images/Segunda/Cardapio.jpeg' 
        ],
        [
            'name' => 'Promoção: Chopp em Dobro',
            'description' => 'Pediu um, ganhou outro. Válido até as 20h.',
            'price' => '12,00',
            'image' => 'images/Segunda/Especial1.jpeg'
        ],
        [
            'name' => 'Promoção: Chopp em Dobro',
            'description' => 'Pediu um, ganhou outro. Válido até as 20h.',
            'price' => '12,00',
            'image' => 'images/Segunda/Especial2.jpeg'
        ],
        [
            'name' => 'Promoção: Chopp em Dobro',
            'description' => 'Pediu um, ganhou outro. Válido até as 20h.',
            'price' => '12,00',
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
        'description' => 'Porção generosa de batatas fritas...',
        'category' => 'porcoes',
        'price' => '35,00',
        'image' => 'images/Fritas.jpg'
    ],
    [
        'name' => 'Lanche de Costela',
        'description' => 'Pão francês especial...',
        'category' => 'lanches',
        'price' => '42,00',
        'image' => 'images/Lanche.jpg'
    ],

    [
        'name' => 'IPA Mr. Costa',
        'description' => 'Cerveja lupulada com notas cítricas de maracujá.',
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
            '<?php echo addslashes($item['description']); ?>', 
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
                        '<?php echo addslashes($item['description']); ?>', 
                        '<?php echo $item['price']; ?>',
                        '<?php echo $item['ibu'] ?? ''; ?>',
                        '<?php echo $item['abv'] ?? ''; ?>'
                    )"
                >
                
                <div class="item-content">
                    <h3 onclick="abrirModal(
                        '<?php echo $item['image']; ?>', 
                        '<?php echo addslashes($item['name']); ?>', 
                        '<?php echo addslashes($item['description']); ?>', 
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
                    <span>Rua Exemplo, 123 - Centro<br>Piracicaba - SP</span>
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

    

<div id="modalBadges" class="tech-badges" style="display:none; margin-bottom:15px;">
    <span id="modalIBU" class="badge badge-ibu"></span>
    <span id="modalABV" class="badge badge-abv"></span>
</div>

<p id="modalDesc"></p>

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
        e.preventDefault(); // Evita recarregar a página
        document.getElementById('modalScannerOverlay').style.display = 'flex';

        const html5QrCode = new Html5Qrcode("reader");
        
        const config = { fps: 10, qrbox: { width: 250, height: 250 } };
        
        // Inicia a câmera traseira
        html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess);
    }

    function onScanSuccess(decodedText, decodedResult) {
        // Supondo que o QR Code seja apenas o número "05" ou texto "05"
        // Redirecionamos para o PHP salvar na sessão
        window.location.href = "index.php?mesa=" + decodedText;
    }

    function fecharScanner() {
        document.getElementById('modalScannerOverlay').style.display = 'none';
        // Recarregar para parar a câmera corretamente é uma boa prática simples
        location.reload(); 
    }
</script>

</body>
</html>