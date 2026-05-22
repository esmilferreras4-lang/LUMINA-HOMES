<?php
// Procesador de Formulario de Contacto

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');

    // Aquí iría la lógica para enviar el correo electrónico (ej. Función mail() de PHP) o insertar en BD
    // Por motivos de demostración:
    $success = true;

    if ($success) {
        // Redirigir de vuelta con estado de éxito o mostrar mensaje
        echo "<script>
            alert('Gracias por su interés, $name. Nos pondremos en contacto pronto.');
            window.location.href = '../index.php';
        </script>";
    } else {
        echo "<script>
            alert('Hubo un error al enviar su mensaje. Intente de nuevo.');
            window.history.back();
        </script>";
    }
} else {
    // Si se accede directamente
    header("Location: ../index.php");
}
?>
