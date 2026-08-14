<?php
/**
 * Rastreamento de cliques no WhatsApp via Meta Conversions API (evento Contact).
 *
 * Chamado por navigator.sendBeacon() no clique do botão de WhatsApp (js/wa-track.js).
 * Deduplica com o Pixel (evento Contact do navegador) pelo mesmo event_id.
 * Reaproveita enviarMetaCAPI() de meta-capi.php e fica inerte até
 * includes/meta-config.php ser preenchido.
 *
 * Observação: um clique no WhatsApp não traz e-mail/telefone, então a
 * correspondência (EMQ) depende de _fbp/_fbc, IP e user-agent — todos já
 * tratados dentro de enviarMetaCAPI().
 */

require_once __DIR__ . '/meta-capi.php';

// O beacon não lê o corpo da resposta — respondemos o mínimo possível.
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    exit;
}

$eventId   = filter_input(INPUT_POST, 'event_id', FILTER_SANITIZE_SPECIAL_CHARS) ?: bin2hex(random_bytes(8));
$sourceUrl = filter_input(INPUT_POST, 'event_source_url', FILTER_SANITIZE_URL) ?: '';
$linkUrl   = filter_input(INPUT_POST, 'link_url', FILTER_SANITIZE_URL) ?: '';

enviarMetaCAPI('Contact', $eventId, [], [
    'content_name' => 'whatsapp_click',
    'link_url'     => $linkUrl,
], $sourceUrl);

http_response_code(204);
