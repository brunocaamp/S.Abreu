<?php
/**
 * Integração Meta Conversions API (CAPI) — S.ABREU
 * Envia eventos server-side (ex.: Lead) deduplicados com o Pixel via event_id.
 *
 * Credenciais: crie includes/meta-config.php (NÃO versionar) definindo:
 *   define('META_DATASET_ID', '000000000000000');
 *   define('META_CAPI_TOKEN', 'EAAG...');
 *   define('META_TEST_EVENT_CODE', ''); // 'TESTxxxxx' só durante testes
 *
 * Enquanto META_DATASET_ID / META_CAPI_TOKEN estiverem vazios, a função
 * enviarMetaCAPI() apenas retorna false — nada é enviado (comportamento inerte).
 */

$__meta_cfg = __DIR__ . '/meta-config.php';
if (is_file($__meta_cfg)) require_once $__meta_cfg;

if (!defined('META_DATASET_ID'))      define('META_DATASET_ID', '');
if (!defined('META_CAPI_TOKEN'))      define('META_CAPI_TOKEN', '');
if (!defined('META_TEST_EVENT_CODE')) define('META_TEST_EVENT_CODE', '');
if (!defined('META_API_VERSION'))     define('META_API_VERSION', 'v25.0');

/** Normaliza (trim + minúsculas) e aplica SHA-256. Retorna null se vazio. */
function metaHash($valor) {
    $valor = trim(mb_strtolower((string)$valor));
    return $valor === '' ? null : hash('sha256', $valor);
}

/** Telefone: só dígitos, garante DDI do Brasil (55) e aplica SHA-256. */
function metaHashPhone($valor) {
    $d = preg_replace('/\D+/', '', (string)$valor);
    if ($d === '') return null;
    if (strlen($d) <= 11) $d = '55' . $d; // adiciona DDI se veio sem
    return hash('sha256', $d);
}

/** Melhor tentativa de IP real do cliente (respeitando proxies comuns). */
function metaClientIp() {
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $k) {
        if (!empty($_SERVER[$k])) {
            $ip = trim(explode(',', $_SERVER[$k])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) return $ip;
        }
    }
    return null;
}

/**
 * Envia um evento para a CAPI. Nunca lança exceção para não quebrar o fluxo do site.
 *
 * @param string $eventName  Ex.: 'Lead'
 * @param string $eventId    MESMO id usado no Pixel (deduplicação)
 * @param array  $user       ['email'=>, 'phone'=>, 'first_name'=>, 'last_name'=>]
 * @param array  $custom     custom_data (ex.: ['form_type'=>'cotacao','value'=>1,'currency'=>'BRL'])
 * @param string $sourceUrl  URL onde o evento ocorreu
 * @return string|false      Resposta da API (para log) ou false
 */
function enviarMetaCAPI($eventName, $eventId, array $user = [], array $custom = [], $sourceUrl = '') {
    if (META_DATASET_ID === '' || META_CAPI_TOKEN === '') return false; // não configurado
    if (!function_exists('curl_init')) return false;                    // cURL indisponível

    $userData = array_filter([
        'em'                => !empty($user['email'])      ? [metaHash($user['email'])]      : null,
        'ph'                => !empty($user['phone'])      ? [metaHashPhone($user['phone'])] : null,
        'fn'                => !empty($user['first_name']) ? [metaHash($user['first_name'])] : null,
        'ln'                => !empty($user['last_name'])  ? [metaHash($user['last_name'])]  : null,
        'client_ip_address' => metaClientIp(),
        'client_user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        'fbp'               => $_COOKIE['_fbp'] ?? null,   // texto puro (não hashear)
        'fbc'               => $_COOKIE['_fbc'] ?? null,   // texto puro (não hashear)
    ], function ($v) { return $v !== null && $v !== [] && $v !== [null]; });

    $event = [
        'event_name'       => $eventName,
        'event_time'       => time(),
        'event_id'         => $eventId,
        'action_source'    => 'website',
        'event_source_url' => $sourceUrl,
        'user_data'        => $userData,
    ];
    if (!empty($custom)) $event['custom_data'] = $custom;

    $payload = ['data' => [$event]];
    if (META_TEST_EVENT_CODE !== '') $payload['test_event_code'] = META_TEST_EVENT_CODE;

    $url = 'https://graph.facebook.com/' . META_API_VERSION . '/'
         . META_DATASET_ID . '/events?access_token=' . urlencode(META_CAPI_TOKEN);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 5,
    ]);
    $resp = curl_exec($ch);
    $err  = curl_error($ch);
    curl_close($ch);

    // Log opcional para depuração (descomente se precisar investigar):
    // @file_put_contents(__DIR__ . '/meta-capi.log',
    //     date('c') . ' | ' . ($err ?: $resp) . PHP_EOL, FILE_APPEND);

    return $err ? false : $resp;
}
