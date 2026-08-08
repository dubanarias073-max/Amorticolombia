<?php
// glasses.php
include __DIR__ . '/../config/config.php'; // tu ruta real a config.php
$pdo = getDBConnection();

// Traer productos desde la base de datos
$productos = $pdo->query("SELECT * FROM items")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda | AmortiColombia</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="icon" href="images/fevicon.png" type="image/gif" />
    <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
    <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
    <style>



        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #00c3ff 0%, #ffff1c 100%);
            font-family: 'Segoe UI', 'Arial', sans-serif;
            color: #222;
        }
        header {
            background: linear-gradient(90deg, #ff512f 0%, #dd2476 100%);
            box-shadow: 0 2px 12px #ff512f22;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .header-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.5rem 2vw;
            max-width: 1200px;
            margin: 0 auto;
        }
        .logo img {
            max-width: 120px;
            height: auto;
            filter: drop-shadow(0 2px 8px #00c3ff55);
            display: block;
        }
        .header-btns {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            border-radius: 12px;
            padding: 8px 10px;
            box-shadow: 0 2px 12px #00c3ff22;
        }
        .header-btns .read_more {
            margin: 0;
            padding: 6px 16px;
            font-size: 1em;
            border-radius: 8px;
            font-weight: 600;
            letter-spacing: 1px;
            background: linear-gradient(90deg, #ff512f 0%, #f09819 100%);
            color: #fff;
            text-decoration: none;
            transition: background 0.2s, color 0.2s, transform 0.2s;
            border: none;
            box-shadow: 0 2px 8px #ff512f33;
            display: inline-block;
        }
        .header-btns .read_more:nth-child(2) {
            background: linear-gradient(90deg,#00c3ff 0%,#ffff1c 100%);
            color: #222;
        }
        .header-btns .read_more:nth-child(3) {
            background: linear-gradient(90deg,#00ffb3 0%,#00c3ff 100%);
            color: #222;
        }
        .header-btns .read_more:nth-child(4) {
            background: linear-gradient(90deg,#ff512f 0%,#dd2476 100%);
            color: #fff;
        }
        .header-btns .read_more:hover {
            filter: brightness(1.1);
            transform: translateY(-2px) scale(1.04);
            text-decoration: none;
        }
        @media (max-width: 767px) {
            .header-bar {
                flex-direction: column;
                gap: 10px;
                padding: 0.5rem 4vw;
            }
            .logo img {
                max-width: 90px;
            }
            .header-btns {
                flex-wrap: wrap;
                justify-content: center;
                padding: 8px 2px;
            }
        }
        .shop-hero {
            background: linear-gradient(120deg, #00c3ff 0%, #ff512f 100%);
            padding: 60px 0 40px 0;
            min-height: 320px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .shop-hero h1 {
            color: #fff;
            font-size: 2.8rem;
            font-weight: 900;
            text-shadow: 0 4px 24px #ff512f55;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }
        .shop-hero p {
            color: #fff;
            font-size: 1.25rem;
            text-shadow: 0 2px 8px #00c3ff33;
        }
        .products-section {
            padding: 60px 0 40px 0;
            background: #fff;
            border-radius: 24px;
            margin: 40px 0;
            box-shadow: 0 4px 24px #00c3ff11;
        }
        .product-card {
            background: linear-gradient(120deg, #f09819 0%, #ff512f 100%);
            border-radius: 16px;
            box-shadow: 0 2px 16px #ff512f22;
            padding: 24px 18px 18px 18px;
            margin-bottom: 32px;
            text-align: center;
            transition: transform 0.18s, box-shadow 0.18s;
            position: relative;
        }
        .product-card:hover {
            transform: translateY(-6px) scale(1.03);
            box-shadow: 0 8px 32px #00c3ff33;
        }
        .product-card img {
            max-width: 120px;
            margin-bottom: 18px;
            border-radius: 12px;
            box-shadow: 0 2px 8px #00c3ff22;
            background: #fff;
        }
        .product-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 10px;
        }
        .product-price {
            font-size: 1.1em;
            font-weight: 700;
            color: #ffff1c;
            margin-bottom: 12px;
        }
        .btn-buy {
            background: linear-gradient(90deg, #00c3ff 0%, #ffff1c 100%);
            color: #222;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1em;
            letter-spacing: 1px;
            font-family: 'Segoe UI', 'Arial', sans-serif;
            padding: 8px 28px;
            box-shadow: 0 2px 8px #00c3ff33;
            transition: background 0.2s, transform 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-buy:hover {
            background: linear-gradient(90deg, #ffff1c 0%, #00c3ff 100%);
            color: #ff512f;
            transform: translateY(-2px) scale(1.04);
            text-decoration: none;
        }
        footer {
            background: linear-gradient(90deg, #ff512f 0%, #dd2476 100%);
            color: #fff;
            padding: 18px 0 8px 0;
            border-radius: 18px 18px 0 0;
            margin-top: 40px;
            box-shadow: 0 -2px 12px #ff512f22;
        }
        footer a {
            color: #ffff1c;
            text-decoration: underline;
            transition: color 0.2s;
        }
        footer a:hover {
            color: #00c3ff;
        }
        @media (max-width: 767px) {
            .shop-hero h1 { font-size: 1.7rem; }
            .products-section { padding: 32px 0 20px 0; margin: 20px 0; }
            .product-card { padding: 18px 8px 14px 8px; }
        }
    </style>
</head>
<body>
    <!-- header -->
    <header>
        <div class="header-bar">
            <div class="logo">
                <a href="home.php"><img src="images/logo.png" alt="Logo AmortiColombia" /></a>
            </div>
            <nav class="header-btns" aria-label="Navegación principal">
                <a href="./pages/login.php" class="read_more">Ingresar</a>
                <a href="glasses.html" class="read_more">Tienda</a>
                <a href="contact.html" class="read_more">Contacto</a>
                <a href="./pages/register.php" class="read_more">Registrarse</a>
            </nav>
        </div>
    </header>
    <!-- HERO TIENDA -->
    <section class="shop-hero">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10 text-center">
          <h1>¡Bienvenido a la Tienda AmortiColombia!</h1>
          <p>Explora nuestra selección de amortiguadores para motos y autos.<br>Calidad, garantía y los mejores precios del país.</p>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col-lg-10 mx-auto">
          <div class="card shadow-sm" style="border-radius:16px;">
            <div class="card-body">
              <h3 class="mb-3" style="color:#ff512f;font-weight:700;">Marcas de Amortiguadores Deportivos</h3>
              <ul class="list-inline" style="font-size:1.1em;">
                <li class="list-inline-item"><span class="badge badge-warning">Gabriel</span></li>
                <li class="list-inline-item"><span class="badge badge-info">Monroe</span></li>
                <li class="list-inline-item"><span class="badge badge-success">KYB</span></li>
                <li class="list-inline-item"><span class="badge badge-primary">Sachs</span></li>
                <li class="list-inline-item"><span class="badge badge-danger">Tokico</span></li>
                <li class="list-inline-item"><span class="badge badge-dark">Bilstein</span></li>
                <li class="list-inline-item"><span class="badge badge-secondary">Fox</span></li>
                <li class="list-inline-item"><span class="badge badge-light">Ohlins</span></li>
                <li class="list-inline-item"><span class="badge badge-warning">Showa</span></li>
                <li class="list-inline-item"><span class="badge badge-info">WP</span></li>
              </ul>
              <p class="mt-2" style="color:#222;">Encuentra amortiguadores deportivos de las mejores marcas para tu moto o auto. Si buscas una marca específica, contáctanos.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


    <!-- HERO TIENDA tal cual estaba -->
    <section class="shop-hero">
      <div class="container text-center">
        <h1>¡Bienvenido a la Tienda AmortiColombia!</h1>
        <p>Explora nuestra selección de amortiguadores para motos y autos.<br>Calidad, garantía y los mejores precios del país.</p>
      </div>
    </section>

    <!-- PRODUCTOS (ahora dinámicos con PHP) -->
    <section class="products-section">
        <div class="container">
            <div class="row">
                <?php foreach($productos as $item): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="product-card">
                        <img src="images/<?php echo $item['imagen']; ?>" alt="<?php echo $item['nombre']; ?>">
                        <div class="product-title"><?php echo $item['nombre']; ?></div>
                        <div class="product-price">$<?php echo number_format($item['precio'], 0, ',', '.'); ?></div>
                        <button class="btn-buy" data-toggle="modal" data-target="#detalle<?php echo $item['id']; ?>">Detalles</button>
                    </div>
                </div>

                <!-- Modal de cada producto -->
                <div class="modal fade" id="detalle<?php echo $item['id']; ?>" tabindex="-1" role="dialog">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="border-radius:16px;">
                      <div class="modal-header" style="border-bottom:0;">
                        <h5 class="modal-title"><?php echo $item['nombre']; ?></h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                      </div>
                      <div class="modal-body text-center">
                        <img src="images/<?php echo $item['imagen']; ?>" alt="<?php echo $item['nombre']; ?>" style="max-width:140px;margin-bottom:12px;">
                        <p><?php echo $item['descripcion']; ?><br>Precio: <b>$<?php echo number_format($item['precio'], 0, ',', '.'); ?></b></p>
                      </div>
                    </div>
                  </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Footer tal cual estaba -->
    <footer style="width:100%; background:linear-gradient(90deg, #00c853, #b2ff59, #ffeb3b); padding:15px 0; margin-top:50px; text-align:center;">
        <p style="margin:0; font-size:14px; color:#111; font-weight:500;">
            © 2025 Todos los derechos reservados. 
            Diseño por <a href="https://html.design/" target="_blank" style="color:#000; text-decoration:none; font-weight:bold;">
                Free Html Templates
            </a>
        </p>
    </footer>

    <!-- Scripts tal cual -->
    <script src="js/jquery.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery-3.0.0.min.js"></script>
    <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="js/custom.js"></script>

    <!-- Konami code -->
    <script>
    const konami = [38,38,40,40,37,39,37,39,66,65];
    let konamiIndex = 0;
    document.addEventListener('keydown', function(e) {
        if (e.keyCode === konami[konamiIndex]) {
            konamiIndex++;
            if (konamiIndex === konami.length) {
                showDinoGame();
                konamiIndex = 0;
            }
        } else {
            konamiIndex = 0;
        }
    });
    function showDinoGame() {
        if (document.getElementById('dino-game-frame')) return;
        const frame = document.createElement('iframe');
        frame.id = 'dino-game-frame';
        frame.src = 'https://pacmanonline.org/game-es';
        frame.style.position = 'fixed';
        frame.style.top = '0';
        frame.style.left = '0';
        frame.style.width = '100vw';
        frame.style.height = '100vh';
        frame.style.zIndex = '9999';
        frame.style.border = 'none';
        document.body.appendChild(frame);
        window.addEventListener('keydown', function escListener(ev) {
            if (ev.key === 'Escape') {
                frame.remove();
                window.removeEventListener('keydown', escListener);
            }
        });
    }
    </script>
</body>
</html>
