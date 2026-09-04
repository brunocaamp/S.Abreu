<?php
/**
 * Template único de post do blog.
 * Uso: defina $slug antes de incluir este arquivo (ver blog-<slug>.php na raiz).
 */

require_once __DIR__ . '/posts_data.php';

$blog_page = true; // habilita css/blog.css no head

// Slug inválido -> 404 amigável
if (!isset($slug) || !isset($blog_posts[$slug])) {
    http_response_code(404);
    $slug = null;
}

if ($slug !== null) {
    $post  = $blog_posts[$slug];
    $dates = sabreu_blog_date_parts($post['date']);

    // Metadados para o <head>
    $page_title       = $post['title'] . ' | S.Abreu Transportadora';
    $page_description = $post['excerpt'];
    $page_keywords    = $post['category'] . ', transporte de cargas, logística, S.Abreu Transportadora';
    $og_type          = 'article';

    // URLs absolutas
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host   = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'www.sabreu.com.br';
    $dir    = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/blog-post.php')), '/');
    $base   = $scheme . '://' . $host;
    $canonical_url = $base . $dir . '/blog/' . $slug . '/';
    $og_image      = $base . $dir . '/' . $post['image'];

    // Navegação anterior/próximo (com base na ordem do array)
    $slugs   = array_keys($blog_posts);
    $pos     = array_search($slug, $slugs, true);
    $prev    = $pos > 0 ? $slugs[$pos - 1] : null;                       // mais recente
    $next    = $pos < (count($slugs) - 1) ? $slugs[$pos + 1] : null;      // mais antigo

    // Posts relacionados (mesma categoria; completa com os demais)
    $related = [];
    foreach ($blog_posts as $s => $p) {
        if ($s !== $slug && $p['category'] === $post['category']) $related[$s] = $p;
    }
    foreach ($blog_posts as $s => $p) {
        if (count($related) >= 3) break;
        if ($s !== $slug && !isset($related[$s])) $related[$s] = $p;
    }
    $related = array_slice($related, 0, 3, true);

    // Compartilhamento
    $share_url  = rawurlencode($canonical_url);
    $share_text = rawurlencode($post['title']);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<?php include 'includes/modules/head.php'; ?>

<body>
    <div class="page-wrapper">
        <!-- Preloader -->
        <div class="preloader"></div>

        <?php include 'includes/modules/header.php'; ?>

        <?php if ($slug === null): ?>
        <!-- Post não encontrado -->
        <section class="page-title" style="background-image: url(images/background/page-title-bg.jpg);">
            <div class="auto-container">
                <div class="title-outer">
                    <h1 class="title">Post não encontrado</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="blog.php">Blog</a></li>
                        <li>404</li>
                    </ul>
                </div>
            </div>
        </section>
        <section class="pt-120 pb-120">
            <div class="auto-container text-center">
                <p>O conteúdo que você procura não está disponível. Volte para o <a href="blog.php">nosso blog</a>.</p>
            </div>
        </section>
        <?php else: ?>

        <!-- Banner -->
        <section class="page-title" style="background-image: url(images/background/page-title-bg.jpg);">
            <div class="auto-container">
                <div class="title-outer">
                    <h1 class="title"><?php echo htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8'); ?></h1>
                    <ul class="page-breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="blog.php">Blog</a></li>
                        <li><?php echo htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8'); ?></li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Blog details -->
        <section class="blog-details pt-120 pb-120">
            <div class="auto-container">
                <div class="row">
                    <!-- Conteúdo -->
                    <div class="col-lg-8 col-md-12">
                        <div class="blog-details__left">
                            <div class="blog-details__img">
                                <img src="<?php echo htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="blog-details__date">
                                    <span class="day"><?php echo $dates['day']; ?></span>
                                    <span class="month"><?php echo $dates['month']; ?></span>
                                </div>
                            </div>
                            <div class="blog-details__content">
                                <ul class="blog-details__meta list-unstyled">
                                    <li><a href="#"><i class="fa-solid fa-user-tie"></i> <?php echo htmlspecialchars($post['author'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                                    <li><a href="#"><i class="fa-solid fa-calendar-days"></i> <?php echo $dates['full']; ?></a></li>
                                    <li><a href="blog.php"><i class="fa-solid fa-folder-open"></i> <?php echo htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                                    <li><a href="#"><i class="fa-regular fa-clock"></i> <?php echo htmlspecialchars($post['read'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                                </ul>
                                <h2 class="blog-details__title"><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></h2>

                                <div class="blog-article">
                                    <?php include __DIR__ . '/content/' . $slug . '.php'; ?>
                                </div>

                                <!-- CTA -->
                                <div class="blog-cta">
                                    <div class="blog-cta__text">
                                        <h3>Precisa de um frete seguro e no prazo?</h3>
                                        <p>Fale agora com a equipe da S.Abreu e solicite a sua cotação.</p>
                                    </div>
                                    <a href="https://wa.me/5524974045981?text=Ol%C3%A1,%20vim%20do%20blog%20e%20gostaria%20de%20uma%20cota%C3%A7%C3%A3o." target="_blank" rel="noopener noreferrer" class="theme-btn btn-style-one">
                                        <span class="btn-title"><i class="fa-brands fa-whatsapp"></i> Solicitar cotação</span>
                                    </a>
                                </div>

                                <!-- Bottom: tags + share -->
                                <div class="blog-details__bottom">
                                    <p class="blog-details__tags">
                                        <span>Tags:</span>
                                        <a href="blog.php"><?php echo htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8'); ?></a>
                                    </p>
                                    <div class="blog-details__social-list">
                                        <a href="https://api.whatsapp.com/send?text=<?php echo $share_text; ?>%20<?php echo $share_url; ?>" target="_blank" rel="noopener noreferrer" aria-label="Compartilhar no WhatsApp"><i class="fab fa-whatsapp"></i></a>
                                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $share_url; ?>" target="_blank" rel="noopener noreferrer" aria-label="Compartilhar no Facebook"><i class="fab fa-facebook-f"></i></a>
                                        <a href="https://twitter.com/intent/tweet?url=<?php echo $share_url; ?>&text=<?php echo $share_text; ?>" target="_blank" rel="noopener noreferrer" aria-label="Compartilhar no X"><i class="fab fa-x-twitter"></i></a>
                                        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $share_url; ?>" target="_blank" rel="noopener noreferrer" aria-label="Compartilhar no LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                                    </div>
                                </div>

                                <!-- Anterior / Próximo -->
                                <div class="nav-links">
                                    <?php if ($prev): ?>
                                    <div class="prev">
                                        <div class="thumb"><a href="blog/<?php echo $prev; ?>/"><img src="<?php echo htmlspecialchars($blog_posts[$prev]['image'], ENT_QUOTES, 'UTF-8'); ?>" alt=""></a></div>
                                        <a href="blog/<?php echo $prev; ?>/" rel="prev"><i class="fa-solid fa-arrow-left-long"></i> <?php echo htmlspecialchars($blog_posts[$prev]['title'], ENT_QUOTES, 'UTF-8'); ?></a>
                                    </div>
                                    <?php endif; ?>
                                    <?php if ($next): ?>
                                    <div class="next">
                                        <div class="thumb"><a href="blog/<?php echo $next; ?>/"><img src="<?php echo htmlspecialchars($blog_posts[$next]['image'], ENT_QUOTES, 'UTF-8'); ?>" alt=""></a></div>
                                        <a href="blog/<?php echo $next; ?>/" rel="next"><?php echo htmlspecialchars($blog_posts[$next]['title'], ENT_QUOTES, 'UTF-8'); ?> <i class="fa-solid fa-arrow-right-long"></i></a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="col-lg-4 col-md-12">
                        <div class="sidebar">
                            <!-- Posts recentes -->
                            <div class="sidebar__single sidebar__post">
                                <h3 class="sidebar__title">Posts recentes</h3>
                                <ul class="sidebar__post-list list-unstyled">
                                    <?php foreach (array_slice($blog_posts, 0, 5, true) as $s => $p): if ($s === $slug) continue; ?>
                                    <li>
                                        <div class="sidebar__post-image"><img src="<?php echo htmlspecialchars($p['image'], ENT_QUOTES, 'UTF-8'); ?>" alt=""></div>
                                        <div class="sidebar__post-content">
                                            <h3><a href="blog/<?php echo $s; ?>/"><?php echo htmlspecialchars($p['title'], ENT_QUOTES, 'UTF-8'); ?></a></h3>
                                            <span class="sidebar__post-content-meta"><i class="fa-solid fa-calendar-days"></i> <?php echo sabreu_blog_date_parts($p['date'])['full']; ?></span>
                                        </div>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>

                            <!-- Categorias -->
                            <div class="sidebar__single sidebar__category">
                                <h3 class="sidebar__title">Categorias</h3>
                                <ul class="sidebar__category-list list-unstyled">
                                    <?php
                                        $cats = [];
                                        foreach ($blog_posts as $p) {
                                            $cats[$p['category']] = ($cats[$p['category']] ?? 0) + 1;
                                        }
                                        foreach ($cats as $cat => $qtd):
                                    ?>
                                    <li<?php echo $cat === $post['category'] ? ' class="active"' : ''; ?>><a href="blog.php"><?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?> <span>(<?php echo $qtd; ?>)</span></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>

                            <!-- CTA -->
                            <div class="sidebar__single sidebar__cta">
                                <h3>Solicite sua cotação</h3>
                                <p>Transporte de cargas secas com segurança e monitoramento 24h por todo o Brasil.</p>
                                <a href="contato.php" class="theme-btn btn-style-one"><span class="btn-title">Fale com a S.Abreu</span></a>
                                <a href="https://wa.me/5524974045981?text=Ol%C3%A1,%20venho%20do%20site.%20Gostaria%20de%20fazer%20uma%20cota%C3%A7%C3%A3o!" target="_blank" rel="noopener noreferrer" class="sidebar__cta-wa"><i class="fa-brands fa-whatsapp"></i> (24) 97404-5981</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Posts relacionados -->
                <?php if (!empty($related)): ?>
                <div class="related-posts pt-60">
                    <div class="sec-title mb-5">
                        <h2 class="title">Leia também</h2>
                    </div>
                    <div class="row">
                        <?php foreach ($related as $s => $p): $d = sabreu_blog_date_parts($p['date']); ?>
                        <div class="blog-block-two col-lg-4 col-md-6 mb-4">
                            <div class="inner-box">
                                <div class="image-box">
                                    <div class="image"><a href="blog/<?php echo $s; ?>/"><img src="<?php echo htmlspecialchars($p['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($p['title'], ENT_QUOTES, 'UTF-8'); ?>"></a></div>
                                    <span class="tag"><?php echo htmlspecialchars($p['category'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </div>
                                <div class="content-box">
                                    <ul class="info list-unstyled">
                                        <li><a href="#"><i class="fa-solid fa-calendar-days"></i> <?php echo $d['full']; ?></a></li>
                                    </ul>
                                    <h4 class="title"><a href="blog/<?php echo $s; ?>/"><?php echo htmlspecialchars($p['title'], ENT_QUOTES, 'UTF-8'); ?></a></h4>
                                    <a href="blog/<?php echo $s; ?>/" class="btn-one-rounded mt-3 d-inline-block">Ler mais</a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </section>
        <?php endif; ?>

        <?php include 'includes/modules/footer.php'; ?>
    </div><!-- End Page Wrapper -->

    <!-- Scroll To Top -->
    <div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-angle-up"></span></div>

    <?php include 'includes/modules/js.php'; ?>
</body>
</html>
