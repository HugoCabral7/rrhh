<?php
// Incluir los archivos necesarios de PHPMailer
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Incluir el archivo de conexión a la base de datos
require 'conexion.php';  // Asegúrate de que la ruta de 'conexion.php' sea correcta

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];

    // Verificar si el correo existe en la base de datos
    $stmt = $conn->prepare("SELECT id_user, email FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Generar un token único
        $token = bin2hex(random_bytes(16)); // Genera un token aleatorio de 32 caracteres
        $expiry = date("Y-m-d H:i:s", strtotime('+1 hour')); // El token expirará en 1 hora

        // Insertar el token en la tabla password_resets
        $stmt = $conn->prepare("INSERT INTO password_resets (email, token, created_at) VALUES (?, ?, ?)");
        $created_at = date("Y-m-d H:i:s");
        $stmt->bind_param("sss", $email, $token, $created_at);
        $stmt->execute();

        // Enviar el correo de recuperación con PHPMailer
        $mail = new PHPMailer(true);
        try {
            // Configuración del servidor SMTP
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com'; // Servidor SMTP de Gmail
            $mail->SMTPAuth = true;
            $mail->Username = 'nicolasnotario1310@gmail.com'; // Tu correo electrónico de Gmail
            $mail->Password = 'foketaqhurgecomm'; // Contraseña de aplicación de Gmail
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Remitente y destinatario
            $mail->setFrom('nicolasnotario1310@gmail.com', 'Recuperación de Contraseña');
            $mail->addAddress($email);

            // Contenido del correo
            $mail->isHTML(true);
            $mail->Subject = 'Recuperación de Contraseña';
            $mail->Body    = 'Haz clic en el siguiente enlace para restablecer tu contraseña: <a href="http://localhost/lp3/rrhh/restablecer.php?token=' . $token . '">Restablecer Contraseña</a>';

            // Enviar el correo
            $mail->send();

            // Mostrar un mensaje de alerta en el navegador antes de redirigir
            echo "<script>
                    alert('El correo ha sido enviado correctamente.');
                    window.location.href = 'index.php?status=email_sent';
                  </script>";
            exit();

        } catch (Exception $e) {
            // Si ocurre un error en el envío del correo
            echo "<script>
                    alert('Error al enviar el correo: {$mail->ErrorInfo}');
                    window.location.href = 'recuperar_contraseña.php';  // Redirigir a la misma página
                  </script>";
            exit();
        }
    } else {
        // Si el correo no está registrado en la base de datos
        echo "<script>
                alert('Este correo no está registrado.');
                window.location.href = 'recuperar_contraseña.php';  // Redirigir a la misma página
              </script>";
        exit();
    }

    $stmt->close();
}

$conn->close();
?>
