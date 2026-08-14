<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

define('SITE_URL','https://alleanzaconstrutora.com.br/');
define('NOME_SITE','https://alleanzaconstrutora.com.br/');
define('EMAIL_CONTATO','contato@alleanzaconstrutora.com.br');

if ($_SERVER["REQUEST_METHOD"] != "POST") response(false, 'Acesso negado!');

//include '../boss/connect.php';
include 'phpmailer/phpmailer.php';

$params = [
    'nome' => filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS) ?? false,
    //'whatsapp' => filter_input(INPUT_POST, 'whatsapp', FILTER_SANITIZE_SPECIAL_CHARS) ?? false,
    'email' => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? false,
    'mensagem' => filter_input(INPUT_POST, 'mensagem', FILTER_SANITIZE_SPECIAL_CHARS) ?? false,
    // 'data' => date('Y-m-d H:i:s'),
];

foreach($params as $p){
    if(!$p){
        response(false, 'Preencha todos os campos');
    }
}

$assunto = 'Contato - ' . $params['nome'];

$mensagem = '
    <table width="500" border="0" align="center" cellpadding="0" cellspacing="0">
		<tbody bgcolor="#009ea7">
			<tr>
				<td align="center" style="background-color:#ffffff; padding: 20px 0;background-color:#102135;height:100px;width:800px">
					<a style="text-align:center;" href="' . SITE_URL . '">
						<img style="width: 175px;" src="' . SITE_URL . 'images/home7-images/logo7.png">
					</a>
				</td>
			</tr>
			<tr>
				<td align="center"><table width="500" border="0" align="center" cellpadding="10" cellspacing="0">
					<tr>
						<td style="font:12px Tahoma, Geneva, sans-serif; color:#18223c;">
							<table width="480" border="0" align="center" bgcolor="#009ea7" cellpadding="0" cellspacing="2" style="font:12px Tahoma, Geneva, sans-serif; color:#18223c;">
								<tr>
									<td height="30" align="left" width="25%" bgcolor="#ffffff"><strong>&nbsp;Data:</strong></td>
									<td align="left" style="padding-left: 5px;" bgcolor="#ffffff">' . date('d/m/Y H:i') . '</td>
								</tr>
								<tr>
									<td height="30" align="left" width="25%" bgcolor="#ffffff"><strong>&nbsp;Nome:</strong></td>
									<td align="left" style="padding-left: 5px;" bgcolor="#ffffff">' . $params["nome"] . '</td>
								</tr>
								<tr>
									<td height="30" align="left" width="25%" bgcolor="#ffffff"><strong>&nbsp;E-mail:</strong></td>
									<td align="left" valign="middle" bgcolor="#ffffff" style="padding-left: 5px;">' . $params["email"] . '</td>
								</tr>
								<tr>
									<td height="30" align="left" bgcolor="#ffffff"><strong>&nbsp;Mensagem:</strong></td>
									<td align="left" valign="middle" bgcolor="#ffffff" style="padding-left: 5px;">' . $params["mensagem"] . '</td>
								</tr>
							</table>
						</td>
					</tr>
				</td>
			</tr>
			<tr>
				<td bgcolor="#13b3b8" align="center">
					<a style="color: #ffffff;padding: 10px;display: block;" href="' . SITE_URL . '/">' . SITE_URL . '</a>
				</td>
			</tr>
		</tbody>
    </table>
';

//CRUD::INSERT('mensagens', $params);



$enviado = $mailer->sendEmail(
    NOME_SITE, 
    explode(',', EMAIL_CONTATO), 
    $assunto, 
    $mensagem
);

if($enviado){
    response(true);
}

response(false, 'Não foi possível enviar o contato! Se o erro persistir, por favor entre em contato pelo nosso Whatsapp!');

function response($status, $message = ''){
    echo json_encode([
        'status'=> $status,
        'message' => $message,
    ]);

    die();
}