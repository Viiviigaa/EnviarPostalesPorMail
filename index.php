<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylesIndex.css">
    <title>PHPMailer</title>
</head>
<body>
<div class="form">
    <h2>Envío de postales</h2>
    <?php
        $directorio = '/var/www/html/ejercicios/ejerMail/img';
        $temas = [];
            if (is_dir($directorio)) {
                if ($a = opendir($directorio)) {
                    while (($tema = readdir($a)) !== false) {
                        if ($tema !== '.' && $tema !== '..' && is_dir($directorio . '/' . $tema)) {
                            $temas[] = $tema;
                        }
                    }
                closedir($a);
                }
            }
        echo "<form action='procesa.php' method='post'>";
        echo "<label for='temas'>Elige uno de los siguientes temas</label>";
        echo "<br><br>";
        echo "<select name='tema' id='tema'>";
        foreach($temas as $tema){
            echo "<option value='" . htmlspecialchars($tema) . "'>".htmlspecialchars($tema)."</option>";
        }
        echo "</select>";
        echo "<br><br>";
        echo "<button type='submit'>Enviar</button>";
        echo "</form>";
    ?>
</div>
</body>
</html>
