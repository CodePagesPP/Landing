<?php


header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


require 'src/PHPMailer.php';
require 'src/SMTP.php';
require 'src/Exception.php';

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $data = json_decode(file_get_contents("php://input"));

    if ($data === null) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "No se recibieron datos JSON válidos."]);
        exit;
    }

    
    $name = $data->name ?? "No proporcionado";
    $address = $data->address ?? "No proporcionado";
    $city = $data->city ?? "";
    $state = $data->state ?? "";
    $zip = $data->zip ?? "";
    $phone = $data->phone ?? "No proporcionado";
    $email = $data->email ?? "";
    $service = $data->service ?? "No especificado";

    if (empty($email) || empty($name) || empty($phone)) {
        http_response_code(400); 
        echo json_encode(["status" => "error", "message" => "Nombre, Email y Teléfono son obligatorios."]);
        exit;
    }

    $correoDestino = "email_user"; 

    
    $contenidoHTML = "
    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; border: 1px solid #111a24; border-radius: 8px; overflow: hidden; background-color: #ffffff;'>
        
        <div style='background-color: #111a24; padding: 25px 30px; text-align: center; border-bottom: 3px solid #b65f33;'>
            <h2 style='color: #ffffff; margin: 0; font-size: 26px; text-transform: uppercase;'>New Quote Request</h2>
            <p style='color: #b65f33; margin: 8px 0 0; font-size: 16px; font-weight: bold;'>Dynamo Roofing Contact Form</p>
        </div>
        
        <div style='padding: 30px;'>
            <h3 style='color: #b65f33; font-size: 20px; margin-bottom: 15px; border-bottom: 2px solid #f4eee7; padding-bottom: 8px;'>Contact Information</h3>
            <table style='width: 100%; border-collapse: collapse; font-size: 16px;'>
                <tr style='border-bottom: 1px solid #f4eee7;'><td style='padding: 12px 0; color: #142131; width: 120px;'><strong>Name:</strong></td><td style='padding: 12px 0; color: #333;'>$name</td></tr>
                <tr style='border-bottom: 1px solid #f4eee7;'><td style='padding: 12px 0; color: #142131;'><strong>Phone:</strong></td><td style='padding: 12px 0; color: #333;'>$phone</td></tr>
                <tr><td style='padding: 12px 0; color: #142131;'><strong>Email:</strong></td><td style='padding: 12px 0; color: #333;'>$email</td></tr>
            </table>
            
            <hr style='border: 0; border-top: 1px dashed #b65f33; margin: 30px 0; opacity: 0.3;'>

            <h3 style='color: #b65f33; font-size: 20px; margin-bottom: 15px; border-bottom: 2px solid #f4eee7; padding-bottom: 8px;'>Service Details</h3>
            <table style='width: 100%; border-collapse: collapse; font-size: 16px;'>
                <tr style='border-bottom: 1px solid #f4eee7;'><td style='padding: 12px 0; color: #142131; width: 120px;'><strong>Service:</strong></td><td style='padding: 12px 0; color: #333;'>$service</td></tr>
                <tr style='border-bottom: 1px solid #f4eee7;'><td style='padding: 12px 0; color: #142131;'><strong>Address:</strong></td><td style='padding: 12px 0; color: #333;'>$address</td></tr>
                <tr style='border-bottom: 1px solid #f4eee7;'><td style='padding: 12px 0; color: #142131;'><strong>City:</strong></td><td style='padding: 12px 0; color: #333;'>$city</td></tr>
                <tr style='border-bottom: 1px solid #f4eee7;'><td style='padding: 12px 0; color: #142131;'><strong>State:</strong></td><td style='padding: 12px 0; color: #333;'>$state</td></tr>
                <tr><td style='padding: 12px 0; color: #142131;'><strong>Zip Code:</strong></td><td style='padding: 12px 0; color: #333;'>$zip</td></tr>
            </table>
        </div>
        
        <div style='background-color: #f4eee7; padding: 20px 30px; text-align: center; border-top: 1px solid #e0e0e0;'>
            <p style='font-size: 13px; color: #142131; margin: 0; font-weight: bold;'>Dynamo Roofing LLC</p>
            <p style='font-size: 12px; color: #555; margin: 5px 0 0;'>This is an automated message from your website's contact form.</p>
        </div>
    </div>
    ";

    $mail = new PHPMailer(true);

    try {
        
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'email_user'; 
        $mail->Password = 'password_application'; 
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom($mail->Username, 'Dynamo Roofing Website');
        $mail->addAddress($correoDestino);

        $mail->isHTML(true);
        
        $mail->Subject = 'New Quote Request from ' . $name . ' (Dynamo Roofing Form)';
        $mail->Body    = $contenidoHTML;

        $mail->send();
        
        http_response_code(200);
        echo json_encode(["status" => "success", "message" => "Message sent successfully."]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Error sending message: {$mail->ErrorInfo}"]);
    }
} else {
    http_response_code(405); 
    echo json_encode(["status" => "error", "message" => "Method Not Allowed."]);
}
?>