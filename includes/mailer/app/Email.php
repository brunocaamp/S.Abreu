<?php 

namespace App;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerExeception;

class Email{
    const HOST = "smtp.gmail.com";
    const USER = "noreply.taticaweb@gmail.com";
    const PASS = "tqlagcvnilrmnkjm";
    const SECURE = "tls";
    const PORT = 465;
    const CHARSET = "UTF-8";

    /**
     * Dados do remetente
     */
    const FROM_EMAIL = "noreply.taticaweb@gmail.com";
    // const FROM_NAME = "Criat Projetos";

    /**
     * Mensagem de erro
     */
    private $error;

    /**
     * Retorna mensagem de erro.
     * @return string
     */
    public function getError(){
        return $this->error;
    }

    /**
     * Realiza o envio do e-mail
     * @param string|array $address
     * @param string $subject
     * @param string $body
     * @param string|array $attachments
     * @param string|array $ccs
     * @param string|array $bccs
     * @return boolean
     */
    public function sendEmail($from_name, $addresses, $subject, $body, $attachments = [], $ccs = [], $bccs = []){
        $this->error = "";

        $obMail = new PHPMailer(true);
        try {
            $obMail->isSMTP(true);
            $obMail->Host = self::HOST;
            $obMail->SMTPAuth = true;
            $obMail->Username = self::USER;
            $obMail->Password = self::PASS;
            $obMail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $obMail->Port = self::PORT;
            $obMail->CharSet = self::CHARSET;

            $obMail->setFrom(self::FROM_EMAIL, $from_name);

            //DESTINATÁRIOS
            $addresses = is_array($addresses) ? $addresses : [$addresses];
            foreach($addresses as $address){
                $obMail->addAddress($address);
            }

            //ANEXOS
            $attachments = is_array($attachments) ? $attachments : [$attachments];
            foreach($attachments as $attachment){
                if(is_array($attachment)){
                    $obMail->addAttachment($attachment[0], $attachment[1]);
                }else{
                    $obMail->addAttachment($attachment);
                }
            }

            //CCS
            $ccs = is_array($ccs) ? $ccs : [$ccs];
            foreach($ccs as $cc){
                $obMail->addCC($cc);
            }
            
            //BCCS
            $bccs = is_array($bccs) ? $bccs : [$bccs];
            foreach($bccs as $bcc){
                $obMail->addBCC($bcc);
            }

            //CONTEÚDo DO E-MAIL
            $obMail->isHTML(true);
            $obMail->Subject = $subject;
            $obMail->Body = $body;

            return $obMail->send();
        } 
        catch (PHPMailerExeception $me) {
            $this->error = $me->getMessage();
            return false;
        }
    }
}

?>