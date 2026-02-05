<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Honeypot check (Anti-spam)
    if (!empty($_POST['honeypot'])) {
        // Si el campo oculto tiene contenido, es un bot. Terminamos silenciosamente.
        die();
    }

    // 2. Sanitización y Validación de Inputs
    // FILTER_SANITIZE_STRING está obsoleto en PHP 8.1+, usamos SPECIAL_CHARS
    $nombre = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $correo = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $mensaje = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS);

    // Validación básica de campos vacíos
    if (empty($nombre) || empty($correo) || empty($mensaje)) {
        echo "Por favor complete todos los campos.";
        exit;
    }

    // Validación de formato de correo
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo "Formato de correo inválido.";
        exit;
    }

    // 3. Configuración del Correo
    $destinatario = "info@webtechcrafter.com";
    $asunto = "Nuevo mensaje de contacto desde WebTechCrafter: $nombre";

    $cuerpo = "Has recibido un nuevo mensaje desde el formulario de contacto.\n\n";
    $cuerpo .= "Nombre: $nombre\n";
    $cuerpo .= "Correo: $correo\n";
    $cuerpo .= "Mensaje:\n$mensaje\n";

    // 4. Cabeceras (Headers) para mejorar entregabilidad (Deliverability)
    $headers = "From: no-reply@webtechcrafter.com\r\n"; // Debería ser un dominio autorizado
    $headers .= "Reply-To: $correo\r\n"; // Para responderle directamente al usuario
    $headers .= "X-Mailer: PHP/" . phpversion();

    // 5. Enviar el correo
    if(mail($destinatario, $asunto, $cuerpo, $headers)){
        echo "<script>alert('¡Mensaje enviado con éxito!'); window.location.href='../index.html';</script>";
    } else {
        echo "Hubo un error al enviar el mensaje. Por favor intente más tarde.";
    }
}
?>