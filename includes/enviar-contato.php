<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

// TODO: ajustar o e-mail de destino definitivo
define('EMAIL_DESTINO', 'contato@sabreu.com.br');
define('NOME_SITE', 'S.ABREU Transportes');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    response(false, 'Acesso negado!');
}

require_once __DIR__ . '/mailer/phpmailer.php';
require_once __DIR__ . '/meta-capi.php';

// Rótulos conhecidos de cada formulário do site. Campos que não vierem no
// POST simplesmente não entram no e-mail, então o mesmo endpoint atende
// tanto o formulário de contato quanto o de cotação sem precisar de branches.
$labels = [
    'nome'          => 'Nome',
    'empresa'       => 'Empresa',
    'email'         => 'E-mail',
    'telefone'      => 'Telefone / WhatsApp',
    'tipo_carga'    => 'Tipo de Carga',
    'data_prevista' => 'Data Prevista',
    'origem'        => 'Origem',
    'destino'       => 'Destino',
    'peso'          => 'Peso Aproximado',
    'volume'        => 'Volume Aproximado',
    'observacoes'   => 'Observações',
    'mensagem'      => 'Mensagem',
];

$dados = [];
foreach ($labels as $campo => $label) {
    $valor = filter_input(INPUT_POST, $campo, FILTER_SANITIZE_SPECIAL_CHARS);
    if ($valor !== null && $valor !== false && trim($valor) !== '') {
        $dados[$label] = trim($valor);
    }
}

$nome  = $dados['Nome'] ?? '';
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?: '';

if (!$nome || !$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    response(false, 'Preencha corretamente os campos obrigatórios.');
}

$tipos = [
    'cotacao' => 'Nova Cotação de Frete',
    'contato' => 'Contato via Site',
];
$tipo    = filter_input(INPUT_POST, 'tipo', FILTER_SANITIZE_SPECIAL_CHARS);
$assunto = ($tipos[$tipo] ?? 'Contato via Site') . ' - ' . $nome;

$linhas = '';
foreach ($dados as $label => $valor) {
    $linhas .= '
                                <tr>
                                    <td height="30" align="left" width="30%" bgcolor="#ffffff"><strong>&nbsp;' . $label . ':</strong></td>
                                    <td align="left" style="padding-left: 5px;" bgcolor="#ffffff">' . nl2br($valor) . '</td>
                                </tr>';
}

$mensagem = '
    <table width="600" border="0" align="center" cellpadding="0" cellspacing="0">
        <tbody bgcolor="#009ea7">
            <tr>
                <td align="center" style="padding: 20px 0; background-color:#102135;">
                    <span style="color:#ffffff; font-size:20px; font-weight:bold;">S.ABREU Transportes</span>
                </td>
            </tr>
            <tr>
                <td align="center">
                    <table width="580" border="0" align="center" cellpadding="10" cellspacing="0" style="font:13px Tahoma, Geneva, sans-serif; color:#18223c;">
                        <tr>
                            <td height="30" align="left" width="30%" bgcolor="#ffffff"><strong>&nbsp;Data:</strong></td>
                            <td align="left" style="padding-left: 5px;" bgcolor="#ffffff">' . date('d/m/Y H:i') . '</td>
                        </tr>' . $linhas . '
                    </table>
                </td>
            </tr>
        </tbody>
    </table>
';

$enviado = $mailer->sendEmail(
    NOME_SITE,
    explode(',', EMAIL_DESTINO),
    $assunto,
    $mensagem
);

if ($enviado) {
    // Meta Conversions API — evento Lead (deduplicado com o Pixel via event_id).
    // Fica inerte enquanto includes/meta-config.php não estiver preenchido.
    $eventId   = filter_input(INPUT_POST, 'event_id', FILTER_SANITIZE_SPECIAL_CHARS)
                 ?: bin2hex(random_bytes(8));
    $sourceUrl = filter_input(INPUT_POST, 'event_source_url', FILTER_SANITIZE_URL) ?: '';
    $telefone  = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_SPECIAL_CHARS) ?: '';

    enviarMetaCAPI('Lead', $eventId,
        ['email' => $email, 'phone' => $telefone, 'first_name' => $nome],
        ['form_type' => $tipo, 'content_name' => $assunto, 'value' => 1, 'currency' => 'BRL'],
        $sourceUrl
    );

    response(true, 'Mensagem enviada com sucesso! Em breve entraremos em contato.');
}

response(false, 'Não foi possível enviar sua mensagem. Tente novamente ou fale conosco pelo WhatsApp.');

function response($status, $message = '')
{
    echo json_encode([
        'status'  => $status,
        'message' => $message,
    ]);
    die();
}
