<?php
/**
 * Ponto de entrada único e dinâmico para os posts do blog.
 * O slug chega via query string (reescrita pelo .htaccess a partir de /blog/<slug>/)
 * e o conteúdo é resolvido em includes/modules/blog/single.php.
 */
$slug = isset($_GET['slug']) ? $_GET['slug'] : null;
require 'includes/modules/blog/single.php';
