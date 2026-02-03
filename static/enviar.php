<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['name'];
    $correo = $_POST['email'];
    $mensaje = $_POST['message'];

    $destinatario = "info@webtechcrafter.com";
    $asunto = "Nuevo mensaje de contacto desde la web";

    $cuerpo = "De: $nombre \n";
    $cuerpo .= "Correo: $correo \n";
    $cuerpo .= "Mensaje: $mensaje";

    // Enviar el correo
    if(mail($destinatario, $asunto, $cuerpo)){
        echo "¡Mensaje enviado con éxito!";
    } else {
        echo "Hubo un error al enviar.";
    }
}
?>