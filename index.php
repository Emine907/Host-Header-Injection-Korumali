<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'PHPMailer/Exception.php';
require_once 'PHPMailer/PHPMailer.php';
require_once 'PHPMailer/SMTP.php';

define('SITE_URL', 'https://host-header-injection-korumali.onrender.com');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? $_POST['email'] : 'kurban@email.com';
    $mock_token = "xyz123abc456secret";
    $reset_link = SITE_URL . "/host_header_injection_korumali/reset.php?token=" . $mock_token;

    // Nesneyi en yalın haliyle türetiyoruz
    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

    try {
        // Sunucu Ayarları
        $mail->isSMTP();
        $mail->Host       = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth   = true;

        $mail->Username   = '4ba7e9ef01370c';
        $mail->Password   = 'c336f6f8e206a8';

        // TLS ayarını hata riskini önlemek için metinsel string olarak veriyoruz
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 2525;
        $mail->CharSet    = 'UTF-8';
        // Alıcı Ayarları
        $mail->setFrom('sistem@guvenlisite.com', 'Guvenli Site');
        $mail->addAddress($email);

        // E-posta İçeriği
        $mail->isHTML(true);
        $mail->Subject = 'Şifre Sıfırlama Talebi';
        $mail->Body    = "
            <h3>Şifrenizi Sıfırlamak İçin Linke Tıklayın</h3>
            <p>Hesabınızın şifresini sıfırlamak icin talepte bulundunuz. Aşağıdaki linke tıklayarak yeni şifrenizi belirleyebilirsiniz:</p>
            <p><a href='{$reset_link}'>{$reset_link}</a></p>
        ";

        $mail->send();

        // Başarılı ekranı
        echo "<html><head><link rel='stylesheet' href='style.css'></head><body>";
        echo "<div style='background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 500px; margin: 50px auto;'>";
        echo "<h2>E-posta Gönderildi!</h2>";
        echo "<p>E-posta adresinize (<strong>" . htmlspecialchars($email) . "</strong>) şifre sıfırlama linki başarıyla gönderildi. Lütfen Mailtrap kutunuzu kontrol edin.</p>";
        echo "<br><a href='index.php' style='text-decoration: none; color: #666;'>← Geri Dön</a>";
        echo "</div></body></html>";

    } catch (\Exception $e) {
        // Exception sınıfının başına ters slash (\) ekleyerek global PHP exception'ı olmasını sağladık
        echo "E-posta gönderilemedi. Hata: {$mail->ErrorInfo}";
    }
    exit;
}

// Form tasarımı çağrılıyor
include 'index.html';
?>

