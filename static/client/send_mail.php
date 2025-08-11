<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Đường dẫn đúng đến thư viện PHPMailer

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name'] ?? '';
    $email   = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';

    $mail = new PHPMailer(true);

    try {
        // Bật debug nếu cần xem chi tiết (xóa sau khi xong)
        // $mail->SMTPDebug = 2;
        // $mail->Debugoutput = 'html';

        // Cấu hình SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'buivandat2503@gmail.com';        // Email của bạn
        $mail->Password   = 'gtgp zikj pcjw bldz';          // Mật khẩu ứng dụng Gmail
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Gửi từ Gmail đã xác thực
        $mail->setFrom('hlinhh18@gmail.com', $name);      // Không dùng $email người dùng ở đây
        $mail->addReplyTo($email, $name);                 // Trả lời sẽ gửi về email người dùng

        // Gửi tới
        $mail->addAddress('hlinhh18@gmail.com');       // Email người nhận

        // Nội dung email
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = nl2br("Từ: $name ($email)<br><br>Nội dung:<br>$message");
        $mail->AltBody = $message;

        $mail->send();
        echo "<script>alert('Gửi email thành công!'); window.location='contact.php';</script>";
    } catch (Exception $e) {
        echo "<script>alert('Lỗi gửi email: {$mail->ErrorInfo}'); window.location='contact.php';</script>";
    }
}
?>