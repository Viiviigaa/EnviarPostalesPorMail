<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylesProcesa.css">
    <title>Document</title>
</head>
<body>
    <?php 
        $tema = $_POST['tema'];
        //Parametros necesarios para la conexion con base de datos
        $host = "localhost";
        $user = "victor";
        $pass = "1234";
        $bd = "clientes";
        /*REALIZAMOS LA CONEXION CON LA BASE DE DATOS*/
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $con = mysqli_connect($host,$user,$pass,$bd);
        $query = "select nombreCliente from clientes;";
        $result = mysqli_query($con, $query);
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    ?>
    <div id="formulario">
    <h2>Selecciona la postal del tema: <?= $tema?></h2>
    <form action="enviaMail.php" method="post">
    <input type="hidden" value='<?= $tema ?>' name='tema'>
    <table border="1px solid black">
    <?php
        switch ($tema) {
            case 'playa':
                $directorio = "img/playa/";
                if ($a = opendir($directorio)) {
                    $columna=0;
                    while (false !== ($archivo = readdir($a))) {       
                        if ($archivo != "." && $archivo != "..") {                                 
                            if ($columna % 5 == 0) {
                                echo "<tr>";
                            }
                            echo "<td><img src='$directorio$archivo' width='100' height='50'><br>
                            <input type='radio' class='check' name='postal' value='$archivo' required><br></td>";
                            $columna ++;
                            if ($columna % 5 == 0) {
                                echo "</tr>";
                            }                       
                        }
                    }
                    echo "</tr>";
                    closedir($a);
                }
                break;
            case 'navidad':
                $directorio = "img/navidad/";
                if ($a = opendir($directorio)) {
                    $columna=0;
                    while (false !== ($archivo = readdir($a))) {       
                        if ($archivo != "." && $archivo != "..") {                                 
                            if ($columna % 5 == 0) {
                                echo "<tr>";
                            }
                            echo "<td><img src='$directorio$archivo' width='200' height='100'><br>
                            <input type='radio' class='check' name='postal' value='$archivo' required><br></td>";
                            $columna ++;
                            if ($columna % 5 == 0) {
                                echo "</tr>";
                            }                       
                        }
                    }
                    echo "</tr>";
                    closedir($a);
                }
                break;
            case 'bosque':
                $directorio = "img/bosque/";
                if ($a = opendir($directorio)) {
                    $columna=0;
                    while (false !== ($archivo = readdir($a))) {       
                        if ($archivo != "." && $archivo != "..") {                                 
                            if ($columna % 5 == 0) {
                                echo "<tr>";
                            }
                            echo "<td><img src='$directorio$archivo' width='200' height='100'><br>
                            <input type='radio' class='check' name='postal' value='$archivo' required><br></td>";
                            $columna ++;
                            if ($columna % 5 == 0) {
                                echo "</tr>";
                            }                       
                        }
                    }
                    echo "</tr>";
                    closedir($a);
                }
                break;
            default:
                break;
        }
    ?>
    </table>
    <br>
    <strong><label>Selecciona el/los destinatarios</label></strong><br>
    <select name='destinatarios[]' multiple size="5" required>
        <?php
            foreach($rows as $row){
                echo "<option value='".$row['nombreCliente'].' '."'>" . $row['nombreCliente'] . "</option>";
            }
        ?>
    </select>
    <br><br>
    <strong><label>Cuerpo del mensaje</label></strong><br>
    <textarea name="cuerpoM" cols="20" rows="2" class="apper" required></textarea><br><br>
    <button type="submit" class="apper">Enviar datos</button>
    </form>
    <br>
    <strong><a href="index.php" style='text-decoration: none'>Volver a la seleccion del tema</a></strong>
    </div>
</body>
</html>