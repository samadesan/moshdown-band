<!DOCTYPE html>
<html lang="es">
    <head>
        <title>Moshdown Band | Inicio</title>
        <?php include 'includes/templates/head.php'; ?>
    </head>
    <body class="bg-black">

    <?php include 'includes/templates/navbar.php'; ?>

    <div id="moshCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active" style="background-image: url('assets/media/img/slide1.jpg');">
                <div class="carousel-caption d-none d-md-block">
                    <h1 class="glitch" data-text="MOSHDOWN">MOSHDOWN</h1>
                    <p>El rugido de Castellón ha despertado.</p>
                </div>
            </div>
            <div class="carousel-item" style="background-image: url('assets/media/img/slide2.jpg');">
                <div class="carousel-caption">
                    <h2>NUEVO TOUR 2026</h2>
                    <p>Sangre, sudor y distorsión.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#moshCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#moshCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <section class="container my-5 py-5 text-center intro-section">
        <div class="row justify-content-center">
            <div class="col-lg-8 border-start border-end border-danger px-4">
                <h2 class="mb-4">Bienvenidos al Abismo</h2>
                <p class="lead">
                    Moshdown no es solo música, es una descarga de adrenalina pura nacida en Castellón de la Plana. Un
                    viaje entre lo gótico y lo demoníaco con la esencia del metal más crudo de los 80.
                </p>
                <img src="assets/media/img/old_school.jpg" class="img-fluid rounded shadow-lg mt-4 border border-secondary" alt="Moshdown">
            </div>
        </div>
    </section>

    <?php include 'includes/templates/footer.php'; ?>
    </body>
</html>