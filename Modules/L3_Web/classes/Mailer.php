<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    public static function sendPasswordReset(string $to, string $link): bool
    {
        if (APP_ENV === 'production') {
            return self::sendViaApi($to, $link);
        }

        return self::sendViaSmtp($to,'Boogle! (par vkmx) - Réinitialisation du mot de passe',"Bonjour,\n\nVous avez demandé une réinitialisation de votre mot de passe. Ouvrez ce lien pour procéder (valable 10 minutes, usage unique) :\n\n".$link);
    }

    private static function sendViaSmtp(string $to, string $subject, string $body): bool
    {
        require_once __DIR__.'/../vendor/autoload.php';

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'partage.univ-eiffel.fr';
            $mail->SMTPAuth = true;
            $mail->Username = getenv('SMTP_USER');
            $mail->Password = getenv('SMTP_PASS');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;
            $mail->CharSet = 'UTF-8';
            $mail->setFrom(getenv('SMTP_USER'), 'Boggle');
            $mail->addAddress($to);
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log('Envoi impossible : '.$mail->ErrorInfo);
            return false;
        }
    }

    private static function sendViaApi(string $to, string $link): bool
    {
        $key = getenv('RELAY_API_KEY');
        if ($key === false || $key === '') {
            error_log('Relais : variable RELAY_API_KEY absente');
            return false;
        }

        $body = json_encode(['type' => 'password_reset','to' => $to,'link' => $link,], JSON_UNESCAPED_SLASHES);

        $ch = curl_init('https://tfressin.fr/elearning/api/v1/send');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer '.$key,
                'Content-Type: application/json',
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
        ]);
        $output = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);

        if ($output === false || $code !== 202) {
            error_log('Relais : code '.$code);
            return false;
        }
        return true;
    }
}