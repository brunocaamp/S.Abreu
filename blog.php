<?php
require_once 'includes/modules/blog/posts_data.php';
$blog_page = true;
$page_title       = 'Blog | S.Abreu Transportadora';
$page_description = 'Conteúdo especializado em transporte rodoviário de cargas: bobinas de aço, escoamento de grãos, monitoramento 24h e logística de insumos industriais.';
$page_keywords    = 'blog transportadora, transporte de cargas, bobinas de aço, escoamento de grãos, monitoramento 24h, S.Abreu';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<?php include 'includes/modules/head.php'; ?>

<body>
    <div class="page-wrapper">
        <!-- Preloader -->
        <div class="preloader"></div>

        <?php include 'includes/modules/header.php'; ?>

        <!-- Banner -->
        <section class="page-title" style="background-image: url(images/background/page-title-bg.jpg);">
            <div class="auto-container">
                <div class="title-outer">
                    <h1 class="title">Blog</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li>Blog</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Listagem de posts -->
        <section class="blog-list-section blog-section-two pt-120 pb-90">
            <div class="auto-container">
                <div class="sec-title center mb-50">
                    <h6 class="sub-title">Notícias e Conteúdos</h6>
                    <h2 class="title">Do frete à estratégia: conteúdo para a sua logística</h2>
                </div>
                <div class="row">
                    <?php foreach ($blog_posts as $slug => $post): $d = sabreu_blog_date_parts($post['date']); ?>
                    <div class="blog-block-two col-lg-4 col-md-6">
                        <div class="inner-box wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                            <div class="image-box">
                                <div class="image">
                                    <a href="blog/<?php echo $slug; ?>/"><img src="<?php echo htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>"></a>
                                </div>
                                <span class="tag"><?php echo htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="content-box">
                                <ul class="info list-unstyled">
                                    <li><a href="#"><i class="fa-solid fa-calendar-days"></i> <?php echo $d['full']; ?></a></li>
                                    <li><a href="#"><i class="fa-regular fa-clock"></i> <?php echo htmlspecialchars($post['read'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                                </ul>
                                <h4 class="title"><a href="blog/<?php echo $slug; ?>/"><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></a></h4>
                                <p class="excerpt"><?php echo htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <a href="blog/<?php echo $slug; ?>/" class="btn-one-rounded">Ler artigo</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <?php include 'includes/modules/footer.php'; ?>
    </div><!-- End Page Wrapper -->

    <!-- Scroll To Top -->
    <div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-angle-up"></span></div>

    <?php include 'includes/modules/js.php'; ?>
</body>
</html>
