<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $your_name = $_POST["your_name"];
    $email      = $_POST["email"];
    $phone      = $_POST["phone"];
    $service    = $_POST["service"];
    $pick_city    = $_POST["pick_city"];
    $del_city    = $_POST["del_city"];
    $message    = $_POST["message"];

    $mail = new PHPMailer(true);

    try {

        
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'sheikhmuzammil676@gmail.com'; 
        $mail->Password = 'ruyr jlmj rkxs dbyu'; 
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

       
        $mail->setFrom($email, $your_name . " " . $service);
        $mail->addAddress('sheikhmuzammil676@gmail.com');

        $mail->isHTML(false);
        $mail->Subject = "New Contact Enquiry";

        $mail->Body =
"Name: $your_name
Email: $email
Phone: $phone
Service: $service
Pick-up City: $pick_city
Delivery City: $del_city

Message:
$message";

if(isset($_FILES['vehicle_image']) && $_FILES['vehicle_image']['error'] == 0){

    $fileTmpPath = $_FILES['vehicle_image']['tmp_name'];
    $fileName = $_FILES['vehicle_image']['name'];

    $mail->addAttachment($fileTmpPath, $fileName);
}
        $mail->send();
        echo "✅ Message sent successfully!";

    } catch (Exception $e) {
        echo "❌ Message could not be sent. Error: {$mail->ErrorInfo}";
    }

} else {
    echo "Invalid request.";
}