<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];
    $boleta_id = $_POST['boleta_id'];

    // Ruta del archivo Word de la boleta
    $ruta_boleta = "boletas/boleta_$boleta_id.docx";

    $mail = new PHPMailer(true);

    try {
        // Configuración del servidor SMTP (ejemplo con Gmail)
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'tu_correo@gmail.com';
        $mail->Password = 'tu_clave_de_aplicacion';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Remitente y destinatario
        $mail->setFrom('tu_correo@gmail.com', 'Sistema POS');
        $mail->addAddress($correo);

        // Contenido del mensaje
        $mail->isHTML(true);
        $mail->Subject = "Boleta de venta #$boleta_id";
        $mail->Body = "
            <h3>Gracias por su compra</h3>
            <p>Adjuntamos su boleta N° <strong>$boleta_id</strong> en formato Word.</p>
        ";

        // Adjuntar la boleta Word
        if (file_exists($ruta_boleta)) {
            $mail->addAttachment($ruta_boleta);
        } else {
            echo json_encode(["ok" => false, "error" => "Archivo de boleta no encontrado"]);
            exit;
        }

        $mail->send();
        echo json_encode(["ok" => true, "mensaje" => "Boleta enviada correctamente al correo $correo"]);
    } catch (Exception $e) {
        echo json_encode(["ok" => false, "error" => "Error al enviar correo: {$mail->ErrorInfo}"]);
    }
}
?>
