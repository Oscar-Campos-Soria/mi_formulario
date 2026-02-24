<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos Recibidos</title>
    
    <link rel="stylesheet" href="../css/styles.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        
        .dato-item {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
            font-size: 16px;
        }
        .dato-item i { color: #007bff; margin-right: 8px; font-size: 18px; }
        .dato-item strong { color: #333; }
        .caja-color { 
            display: inline-block; width: 25px; height: 25px; 
            border-radius: 5px; vertical-align: middle; border: 1px solid #ccc;
        }
        .btn-volver {
            display: block; text-align: center; text-decoration: none; margin-top: 20px;
        }
    </style>
</head>
<body>

    <div class="contenedor-formulario">
        <h2><i class="bi bi-clipboard2-check-fill"></i> Resumen de Datos</h2>
        
        <?php
        // 1. Verificamos que los datos hayan llegado por el método POST
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            // 2. Capturamos las variables. 
            // Usamos "?? 'texto'" por si el usuario dejó un campo vacío, no marque error.
            $nombre = $_POST['nombre'] ?? 'No especificado';
            $clave_original = $_POST['clave'] ?? '';
            // password_hash es la función nativa y más segura de PHP para encriptar claves
            $clave_encriptada = password_hash($clave_original, PASSWORD_DEFAULT);


            $correo = $_POST['correo'] ?? 'No especificado';
            $telefono = !empty($_POST['telefono']) ? $_POST['telefono'] : 'No especificado';
            $edad = !empty($_POST['edad']) ? $_POST['edad'] : 'No especificada';
            $fecha = !empty($_POST['fecha_nacimiento']) ? $_POST['fecha_nacimiento'] : 'No especificada';
            $hora = !empty($_POST['hora']) ? $_POST['hora'] : 'No especificada';
            $genero = $_POST['genero'] ?? 'No especificado';
            $boletin = isset($_POST['boletin']) ? 'Sí' : 'No'; // Checkbox funciona distinto
            $pais = !empty($_POST['pais']) ? $_POST['pais'] : 'No especificado';
            $nivel = $_POST['nivel'] ?? '0';
            $color = $_POST['color_favorito'] ?? '#ffffff';
            $comentarios = !empty($_POST['comentarios']) ? $_POST['comentarios'] : 'Sin comentarios';

            // 3. Capturamos la información del archivo (Los archivos viajan en $_FILES, no en $_POST)
            $nombre_archivo = "Ningún archivo seleccionado";
            if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] == 0) {
                $nombre_archivo = $_FILES['archivo']['name'];
            }

            // 4. Imprimimos los resultados mezclando HTML, variables de PHP y los iconos
            echo "<div class='dato-item'><i class='bi bi-person-badge'></i> <strong>Nombre:</strong> $nombre</div>";
            echo "<div class='dato-item'><i class='bi bi-envelope-at'></i> <strong>Correo:</strong> $correo</div>";
            echo "<div class='dato-item'><i class='bi bi-shield-lock-fill'></i> <strong>Contraseña (Segura):</strong> $clave_encriptada</div>";


            echo "<div class='dato-item'><i class='bi bi-telephone'></i> <strong>Teléfono:</strong> $telefono</div>";
            echo "<div class='dato-item'><i class='bi bi-123'></i> <strong>Edad:</strong> $edad años</div>";
            echo "<div class='dato-item'><i class='bi bi-calendar-check'></i> <strong>Fecha:</strong> $fecha</div>";
            echo "<div class='dato-item'><i class='bi bi-clock-history'></i> <strong>Hora:</strong> $hora</div>";
            echo "<div class='dato-item'><i class='bi bi-gender-ambiguous'></i> <strong>Género:</strong> $genero</div>";
            echo "<div class='dato-item'><i class='bi bi-newspaper'></i> <strong>Suscrito al Boletín:</strong> $boletin</div>";
            echo "<div class='dato-item'><i class='bi bi-globe-americas'></i> <strong>País:</strong> $pais</div>";
            echo "<div class='dato-item'><i class='bi bi-speedometer2'></i> <strong>Nivel Seleccionado:</strong> $nivel%</div>";
            
            // Para el color, usamos un poco de CSS en línea para pintar una cajita con el color que eligió
            echo "<div class='dato-item'><i class='bi bi-palette'></i> <strong>Color Elegido:</strong> <span class='caja-color' style='background-color: $color;'></span> ($color)</div>";
            
            echo "<div class='dato-item'><i class='bi bi-file-earmark-arrow-up'></i> <strong>Archivo:</strong> $nombre_archivo</div>";
            
            // htmlspecialchars evita que si el usuario escribe código malicioso en los comentarios, se ejecute.
            echo "<div class='dato-item'><i class='bi bi-chat-left-text'></i> <strong>Comentarios:</strong> <br>" . htmlspecialchars($comentarios) . "</div>";

        } else {
            // Si alguien intenta entrar a procesar.php directamente sin llenar el form, le mostramos esto:
            echo "<p>No se han recibido datos. Por favor, llena el formulario primero.</p>";
        }
        ?>

        <a href="../index.html" class="btn-enviar btn-volver"><i class="bi bi-arrow-left-circle-fill"></i> Volver al formulario</a>
    </div>

</body>
</html>