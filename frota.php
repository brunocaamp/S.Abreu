<?php
require 'includes/data/veiculos.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<?php include 'includes/modules/head.php'; ?>

<body>
    <div class="page-wrapper">
        <?php include 'includes/modules/header.php'; ?>

        <section class="page-title" style="background-image: url(images/background/page-title-bg.jpg);">
            <div class="auto-container">
                <div class="title-outer">
                    <h1 class="title">Nossa Frota</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li>Frota</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="service-section-five pt-120 pb-120">
            <div class="auto-container">
                <div class="sec-title center">
                    <h6 class="sub-title wow fadeInUp">
                        <span class="triangle triangle1"></span>
                        <span class="triangle triangle2"></span>
                        Nossa Frota
                    </h6>
                    <h2 class="title text-white wow fadeInUp" data-wow-delay=".2s">Veículos preparados para <br> cada tipo de
                        operação</h2>
                    <p class="text mt-20 mb-30 text-white mx-auto wow fadeInUp" data-wow-delay=".4s"
                        style="max-width: 800px; font-size: 16px; line-height: 1.6; opacity: 0.85;">
                        A S.ABREU conta com uma frota de 22 caminhões, preparada para atender diferentes tipos de carga seca,
                        com capacidade, estrutura e configurações adequadas para operações de médio e grande porte.
                    </p>
                </div>
            </div>
            <div class="service-wrapper">
                <div class="row">
                    <?php foreach ($veiculos as $slug => $veiculo): ?>
                    <div class="col-xxl-3 col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                        <div class="service-card-items frota-card"
                            style="background-image: url('<?= htmlspecialchars($veiculo['imagem']) ?>');">
                            <div class="frota-card__overlay"></div>
                            <div class="frota-card__content">
                                <h3><a href="veiculo.php?slug=<?= urlencode($slug) ?>"><?= htmlspecialchars($veiculo['nome']) ?></a></h3>
                                <p><?= htmlspecialchars($veiculo['resumo']) ?></p>
                                <a href="veiculo.php?slug=<?= urlencode($slug) ?>" class="btn-two btn-sm">Ver detalhes <i
                                        class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <?php include 'includes/modules/home/formulario.php'; ?>
        <?php include 'includes/modules/footer.php'; ?>
    </div>
    <?php include 'includes/modules/js.php'; ?>
</body>

</html>
