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
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>AmortiColombia</title>
   <meta name="keywords" content="">
   <meta name="description" content="">
   <meta name="author" content="">
   <link rel="stylesheet" href="css/bootstrap.min.css">
   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="css/responsive.css">
   <link rel="icon" href="images/fevicon.png" type="image/gif" />
   <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
   <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
   <style>


body:active, body:focus {
  cursor: url('/amorticolombia/views/images/cursor2.png') 0 0, auto;
}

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
      /* GRAN PORTADA */
      .hero-section {
         min-height: 90vh;
         display: flex;
         align-items: center;
         justify-content: center;
         background: linear-gradient(120deg, #00c3ff 0%, #ff512f 100%);
         position: relative;
         overflow: hidden;
         padding: 0;
      }
      .hero-bg {
         position: absolute;
         top: 0; left: 0; width: 100%; height: 100%;
         background: url('images/colombia.png') no-repeat right bottom/contain;
         opacity: 0.08;
         z-index: 1;
      }
      .hero-content {
         position: relative;
         z-index: 2;
         text-align: left;
         max-width: 700px;
         margin-left: 5vw;
      }
      .hero-content h1 {
         font-size: 3.5rem;
         font-weight: 900;
         color: #fff;
         text-shadow: 0 4px 24px #ff512f55;
         margin-bottom: 18px;
         letter-spacing: 2px;
      }
      .hero-content .highlight {
         color: #ffff1c;
         background: linear-gradient(90deg, #ff512f 0%, #00c3ff 100%);
         padding: 0 12px;
         border-radius: 8px;
         box-shadow: 0 2px 12px #00c3ff33;
      }
      .hero-content p {
         font-size: 1.35rem;
         color: #fff;
         margin-bottom: 30px;
         text-shadow: 0 2px 8px #00c3ff33;
      }
      .hero-btns .read_more {
         margin-right: 18px;
         margin-bottom: 10px;
      }
      .hero-img {
         position: absolute;
         right: 7vw;
         bottom: 0;
         z-index: 2;
         max-width: 420px;
         width: 38vw;
         min-width: 220px;
         filter: drop-shadow(0 8px 32px #ff512f44);
         animation: floatY 3.5s ease-in-out infinite alternate;
      }
      @keyframes floatY {
         0% { transform: translateY(0);}
         100% { transform: translateY(-24px);}
      }
      .read_more {
         display: inline-block;
         margin-top: 18px;
         padding: 12px 38px;
         background: linear-gradient(90deg, #ff512f 0%, #f09819 100%);
         color: #fff;
         border-radius: 8px;
         font-weight: 700;
         font-size: 1.15em;
         letter-spacing: 1px;
         box-shadow: 0 2px 8px #ff512f33;
         text-decoration: none;
         transition: background 0.2s, transform 0.2s;
         border: none;
      }
      .read_more:hover {
         background: linear-gradient(90deg, #f09819 0%, #ff512f 100%);
         color: #fff;
         transform: translateY(-2px) scale(1.04);
         text-decoration: none;
      }
      /* SECCIONES */
      .about, .shop {
         padding: 60px 0 40px 0;
         background: #fff;
         border-radius: 24px;
         margin: 40px 0;
         box-shadow: 0 4px 24px #00c3ff11;
      }
      .about_img img, .shop_img img {
         max-width: 100%;
         border-radius: 16px;
         box-shadow: 0 2px 16px #ff512f22;
      }
      .titlepage h2 {
         color: #00c3ff;
         font-weight: 700;
         margin-bottom: 18px;
      }
      .titlepage p, .titlepage ul {
         color: #333;
         font-size: 1.08em;
      }
      .titlepage ul {
         margin-top: 10px;
         margin-bottom: 0;
         padding-left: 20px;
      }
      .titlepage ul li {
         margin-bottom: 6px;
      }
      /* FOOTER */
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
      /* LOADER */
      .loader_bg {
         position: fixed;
         z-index: 9999;
         background: #fff;
         width: 100vw;
         height: 100vh;
         top: 0; left: 0;
         display: flex;
         align-items: center;
         justify-content: center;
      }
      .loader img {
         width: 90px;
         height: 90px;
      }
      @media (max-width: 991px) {
         .hero-content h1 { font-size: 2.2rem; }
         .hero-img { max-width: 220px; right: 2vw; }
         .hero-content { margin-left: 0; }
      }
      @media (max-width: 767px) {
         .hero-section {
            min-height: 60vh;
            padding: 40px 0 0 0;
         }
         .hero-img {
            position: static;
            display: block;
            margin: 30px auto 0 auto;
            width: 60vw;
            min-width: 120px;
            max-width: 220px;
         }
         .about, .shop {
            padding: 32px 0 20px 0;
            margin: 20px 0;
         }
      }
      /* Carrusel Productos */
      #productosCarousel { background:#fff; border-radius:32px; box-shadow:0 4px 32px #00c3ff22; padding:32px 0; margin:40px auto; max-width:1200px; }
      #productosCarousel .carousel-item img { border-radius:24px; box-shadow:0 4px 32px #00c3ff44; max-width:100%; }
      #productosCarousel .carousel-item h5 { color:#00c3ff; font-weight:700; margin-top:10px; }
      #productosCarousel .carousel-item p { font-weight:600; }
      .carousel-control-prev-icon, .carousel-control-next-icon { background-color:#00c3ff88; border-radius:50%; padding:20px; }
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
                <a href="glasses.php" class="read_more">Tienda</a>
                <a href="contact.html" class="read_more">Contacto</a>
                <a href="./pages/register.php" class="read_more">Registrarse</a>
            </nav>
        </div>
    </header>

   <!-- Hero Section -->
   <section class="hero-section">
      <div class="hero-bg"></div>
      <div class="container-fluid">
         <div class="row align-items-center">
            <div class="col-lg-7 col-md-12">
               <div class="hero-content">
                  <h1><span class="highlight">AMORTICOLOMBIA</span><br>¡Bienvenido a la tienda líder en amortiguadores!</h1>
                  <p>Encuentra los mejores amortiguadores para motos y autos en Colombia.<br>Calidad, respaldo y precios increíbles.<br>¡Haz tu viaje más seguro y cómodo!</p>
                  <div class="hero-btns">
                     <a class="read_more" href="/amorticolombia/views/pages/register.php" style="background:linear-gradient(90deg,#00c3ff 0%,#ffff1c 100%);color:#222;">Registrate</a>
                  </div>
               </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
               <img src="images/colombia.png" alt="Bandera de Colombia" class="hero-img">
            </div>
         </div>
      </div>
   </section>

   <!-- CARRUSEL DE PRODUCTOS DEBAJO DE LA PORTADA -->
<section style="padding:40px 0; background:#f5f5f5;">
    <div id="productosCarousel" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
            <?php
            $activo = "active";
            foreach($productos as $producto): ?>
                <div class="carousel-item <?= $activo ?>">
                    <div class="d-flex justify-content-center align-items-center" style="min-height:400px;">
                        <div class="text-center">
                            <img src="<?= BASE_URL ?>/views/images/<?= $producto['imagen'] ?>" 
                                 alt="<?= $producto['nombre'] ?>" 
                                 style="max-width:500px; width:90%; height:auto; border-radius:24px; box-shadow:0 8px 32px #00c3ff44;">
                            <h2 style="font-size:2.5em; color:#00c3ff; font-weight:800; margin-top:20px;"><?= $producto['nombre'] ?></h2>
                            <p style="font-size:1.3em; font-weight:600;">$<?= number_format($producto['precio'],0,",",".") ?></p>
                        </div>
                    </div>
                </div>
            <?php $activo = ""; endforeach; ?>
        </div>

        <!-- Flechas de navegación -->
        <a class="carousel-control-prev" href="#productosCarousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" style="background-color:#00c3ff88; border-radius:50%; padding:20px;" aria-hidden="true"></span>
        </a>
        <a class="carousel-control-next" href="#productosCarousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon" style="background-color:#00c3ff88; border-radius:50%; padding:20px;" aria-hidden="true"></span>
        </a>
        
    <!-- Botón ir a tienda -->
    <div class="text-center mt-4">
        <a href="glasses.php" 
           style="display:inline-block; padding:14px 32px; font-size:1.2em; font-weight:700; color:#fff; background: linear-gradient(90deg,#00c3ff 0%,#ff512f 100%); border-radius:12px; box-shadow:0 6px 24px #00c3ff44; text-decoration:none; transition:transform 0.2s, filter 0.2s;">
           Ir a Tienda
        </a>
    </div>
</section>


   <!-- Footer -->
   <footer class="text-center py-3" style="background:linear-gradient(90deg,#ff512f 0%,#dd2476 100%); color:#fff;">
      © 2025 Todos los derechos reservados. Diseño por <a href="https://html.design/" style="color:#ffff1c;">Free Html Templates</a>
   </footer>

   <script src="js/jquery.min.js"></script>
   <script src="js/popper.min.js"></script>
   <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
