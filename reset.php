<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$error_message = "";
$success_message = "";

define('SITE_URL', 'http://localhost');
$token = isset($_GET['token']) ? $_GET['token'] : '';
$mock_token = "xyz123abc456secret";


if ($token !== $mock_token) {
    echo "Geçersiz veya süresi dolmuş token!";
} else {
    $incoming_token = htmlspecialchars($_GET['token']);
}

// Şifre güncelleme butonuna basıldığında (POST isteği) çalışacak simülasyon
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$new_password = $_POST['password'];

	if ($password !== $password_confirm) {
    		$error_message = "Hata: Girdiğiniz şifreler birbiriyle eşleşmiyor!";
	} else {
   		$success_message = "Şifreniz başarıyla güncellendi!";
	}
	header("Location: " .SITE_URL . "\login.php?status=success");
    exit;
}

// Tasarım dosyasını (HTML) çağırıyoruz
include 'reset.html';
?>
