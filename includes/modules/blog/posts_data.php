<?php
/**
 * Base de dados dos posts do blog da S.Abreu.
 * A ordem do array define a ordem de exibição na listagem (mais recente primeiro).
 * Cada post aponta para o seu conteúdo em: includes/modules/blog/content/<slug>.php
 */

$blog_posts = [

    'transporte-bobinas-aco-guia-definitivo' => [
        'title'    => 'O Guia Definitivo para o Transporte de Bobinas de Aço: Segurança, Normas e Amarração Correta',
        'category' => 'Bobinas de Aço',
        'author'   => 'S.Abreu Transportadora',
        'date'     => '2026-08-11',
        'image'    => 'images/blog/post-bobinas-aco.jpg',
        'read'     => '7 min de leitura',
        'excerpt'  => 'Entenda os desafios, as normas do CONTRAN (Resolução 945/2022) e as melhores práticas de amarração para transportar bobinas de aço com total segurança.',
    ],

    'riscos-transporte-bobinas-aco' => [
        'title'    => 'Os 5 Maiores Riscos no Transporte de Bobinas de Aço (e como evitá-los)',
        'category' => 'Bobinas de Aço',
        'author'   => 'S.Abreu Transportadora',
        'date'     => '2026-08-04',
        'image'    => 'images/blog/post-vanderleia.jpg',
        'read'     => '6 min de leitura',
        'excerpt'  => 'Do efeito guilhotina ao roubo de cargas: conheça os 5 principais riscos do transporte de bobinas de aço e como uma logística de excelência os neutraliza.',
    ],

    'erros-contratar-transportadora-escoamento-safra' => [
        'title'    => '4 Erros Fatais ao Contratar uma Transportadora para o Escoamento da sua Safra',
        'category' => 'Agronegócio',
        'author'   => 'S.Abreu Transportadora',
        'date'     => '2026-07-28',
        'image'    => 'images/blog/post-graos.jpg',
        'read'     => '6 min de leitura',
        'excerpt'  => 'Quebra de transporte, contaminação cruzada e falta de rastreabilidade: evite os erros mais caros na hora de escolher quem vai transportar sua safra.',
    ],

    'papel-estrategico-transportadora-escoamento-graos' => [
        'title'    => 'O Papel Estratégico da Transportadora no Escoamento de Grãos e Lucratividade do Agro',
        'category' => 'Agronegócio',
        'author'   => 'S.Abreu Transportadora',
        'date'     => '2026-07-21',
        'image'    => 'images/blog/post-graneleiro.jpg',
        'read'     => '7 min de leitura',
        'excerpt'  => 'No agro de alta performance, a transportadora deixa de ser fornecedor e vira parceiro logístico. Entenda o que exigir de um SLA rigoroso no escoamento de grãos.',
    ],

    'rastreamento-monitoramento-24h-cargas-alto-valor' => [
        'title'    => 'Rastreamento e Monitoramento 24h: O Escudo Invisível no Transporte de Cargas de Alto Valor',
        'category' => 'Rastreamento e Segurança',
        'author'   => 'S.Abreu Transportadora',
        'date'     => '2026-07-14',
        'image'    => 'images/blog/post-monitoramento.jpg',
        'read'     => '7 min de leitura',
        'excerpt'  => 'Cercas eletrônicas, bloqueio remoto e gerenciamento de risco: como o monitoramento 24h protege cargas de alto valor e garante a validade do seguro (DDR).',
    ],

    'monitoramento-24h-visibilidade-tempo-real' => [
        'title'    => 'Monitoramento 24h: Como a Visibilidade em Tempo Real Otimiza o Seu Estoque e Vendas',
        'category' => 'Rastreamento e Segurança',
        'author'   => 'S.Abreu Transportadora',
        'date'     => '2026-07-07',
        'image'    => 'images/blog/post-visibilidade.jpg',
        'read'     => '6 min de leitura',
        'excerpt'  => 'Muito além da segurança: veja como a visibilidade da cadeia de suprimentos (ETA e Control Tower) vira vantagem competitiva na gestão de estoque e vendas.',
    ],

];

/**
 * Formata a data ISO (Y-m-d) em partes úteis para exibição em pt-BR.
 */
function sabreu_blog_date_parts($iso) {
    $meses = [1 => 'Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
    $meses_full = [1 => 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
    $ts = strtotime($iso);
    $m  = (int) date('n', $ts);
    return [
        'day'       => date('d', $ts),
        'month'     => $meses[$m],
        'month_full'=> $meses_full[$m],
        'year'      => date('Y', $ts),
        'full'      => date('d', $ts) . ' de ' . $meses_full[$m] . ' de ' . date('Y', $ts),
    ];
}
