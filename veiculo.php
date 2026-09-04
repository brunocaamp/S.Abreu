<?php
require 'includes/data/veiculos.php';

$slug = isset($_GET['slug']) ? $_GET['slug'] : '';

if (!isset($veiculos[$slug])) {
    header('Location: frota.php');
    exit;
}

$veiculo = $veiculos[$slug];
$whatsappTexto = rawurlencode("Olá, venho do site. Gostaria de fazer uma cotação sobre o {$veiculo['nome']}!");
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
                    <h1 class="title"><?= htmlspecialchars($veiculo['nome']) ?></h1>
                    <ul class="page-breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="frota.php">Frota</a></li>
                        <li><?= htmlspecialchars($veiculo['nome']) ?></li>
                    </ul>
                </div>
            </div>
        </section>

        <style>
            .vehicle-detail__img {
                width: 100%;
                height: 100%;
                min-height: 340px;
                aspect-ratio: 1 / 1;
                object-fit: cover;
                display: block;
            }
        </style>

        <section class="services-details pt-120 pb-100">
            <div class="container">
                <div class="sec-title center mb-50">
                    <h6 class="sub-title wow fadeInUp">
                        <span class="triangle triangle1"></span>
                        <span class="triangle triangle2"></span>
                        Sobre o Veículo
                    </h6>
                    <h2 class="title wow fadeInUp"><?= htmlspecialchars($veiculo['nome']) ?></h2>
                </div>

                <div class="row align-items-center">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <img src="<?= htmlspecialchars($veiculo['imagem']) ?>" alt="<?= htmlspecialchars($veiculo['nome']) ?>" class="vehicle-detail__img rounded-4">
                    </div>

                    <div class="col-lg-6">
                        <div class="services-details__content">
                            <p class="mb-30"><?= htmlspecialchars($veiculo['descricao']) ?></p>

                            <h3 class="mb-4">Destaques</h3>
                            <ul class="outcome-list mb-5">
                                <?php foreach ($veiculo['destaques'] as $destaque): ?>
                                <li><i class="fa-solid fa-check"></i> <?= htmlspecialchars($destaque) ?></li>
                                <?php endforeach; ?>
                            </ul>

                            <div class="btn-wrp">
                                <a href="https://wa.me/5524974045981?text=<?= $whatsappTexto ?>" target="_blank" class="btn-two">
                                    Solicitar orçamento para este veículo <i class="fa-solid fa-angle-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-5 pt-5 border-top">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <div class="sidebar-service-list">
                            <h4 class="title">Outros Veículos</h4>
                            <ul>
                                <?php foreach ($veiculos as $outroSlug => $outroVeiculo): ?>
                                    <?php if ($outroSlug === $slug) continue; ?>
                                <li>
                                    <a href="veiculo.php?slug=<?= urlencode($outroSlug) ?>">
                                        <i class="fa-solid fa-arrow-right"></i>
                                        <span><?= htmlspecialchars($outroVeiculo['nome']) ?></span>
                                    </a>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="sidebar-service-list">
                            <h4 class="title">Fale Conosco</h4>
                            <ul class="address">
                                <li><a href="https://wa.me/5524974045981?text=Ol%C3%A1,%20venho%20do%20site.%20Gostaria%20de%20fazer%20uma%20cota%C3%A7%C3%A3o!" target="_blank">+55 (24) 97404-5981</a></li>
                                <li><a href="mailto:contato@sabreu.com.br">contato@sabreu.com.br</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php include 'includes/modules/home/formulario.php'; ?>
        <?php include 'includes/modules/footer.php'; ?>
    </div>
    <?php include 'includes/modules/js.php'; ?>
</body>

</html>
