<head>
    <meta charset="utf-8">
   
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-5CJ2PT72');</script>
    <!-- End Google Tag Manager -->
    <?php
        // Valores padrão do site; podem ser sobrescritos definindo estas variáveis
        // antes de incluir este arquivo (ex.: páginas de blog).
        $default_title       = 'S.Abreu - Transportadora';
        $default_description = 'S.Abreu Transportadora - Soluções logísticas e de transporte rodoviário de cargas com segurança, eficiência e frota qualificada para atender sua empresa.';
        $meta_title       = isset($page_title) ? $page_title : $default_title;
        $meta_description = isset($page_description) ? $page_description : $default_description;
        $meta_keywords    = isset($page_keywords) ? $page_keywords : 'transportadora, transporte rodoviário, transporte de cargas, logística, S.Abreu';
        $meta_og_image    = isset($og_image) ? $og_image : 'images/logo.png';
        $meta_og_type     = isset($og_type) ? $og_type : 'website';
    ?>
    <title><?php echo htmlspecialchars($meta_title, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($meta_description, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($meta_keywords, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="author" content="S.Abreu">
    <?php if (isset($canonical_url)): ?>
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo htmlspecialchars($meta_title, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($meta_description, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($meta_og_image, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:type" content="<?php echo htmlspecialchars($meta_og_type, ENT_QUOTES, 'UTF-8'); ?>">
    <!-- Stylesheets -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/flatpickr.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/slick-theme.css">
    <link rel="stylesheet" type="text/css" href="css/slick.css">
    <?php if (isset($blog_page)): ?>
    <link href="css/blog.css" rel="stylesheet">
    <?php endif; ?>

    <link rel="shortcut icon" href="images/favicon.png" type="image/x-icon">
    <link rel="icon" href="images/favicon.png" type="image/x-icon">
    <!-- Responsive -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>