<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        require './PHPMailer-master/src/Exception.php';
        require './PHPMailer-master/src/PHPMailer.php';
        require './PHPMailer-master/src/SMTP.php';
        
        function enviarEmail($email, $asunto, $body, $attach){
            $recipients =$email;
            $mail = new PHPMailer();
            $mail -> isSMTP();
            $mail -> Mailer = "SMTP";
            $mail -> SMTPAuth = true;
            $mail -> isHTML(true);
            $mail -> SMTPAutoTLS = false;
            $mail -> Port = 25;
            $mail -> CharSet = 'UTF-8';
            $mail -> Host = "localhost";
            $mail -> Username = "victor";
            $mail -> Password = "12345678";
            $mail -> setFrom('victor@informaticascarlatti.es');

            if(isset($attach)){
                $mail -> addAttachment($attach);
            }

            if(is_array($email)){
                foreach($recipients as $email){
                    $mail->addAddress($email);
                }
            }else{
                $mail -> addAddress($email);
            }
            $mail -> Subject = $asunto;
            $mail -> Body = $body;

            if(!$mail -> send()){
                echo $mail->ErrorInfo;
            }else{
                echo 'El mensaje ha sido enviado correctamente. Revise su bandeja de entrada.';
                echo "<strong><a href='index.php'>Enviar una nueva postal</a></strong>";
            }
        } 
        
        $con = new PDO("mysql:host=localhost; dbname=clientes", "victor", "1234");
        $preparedStatement = $con -> prepare("Select email, nombreCliente from clientes");
        $preparedStatement->execute();
        $emails = $preparedStatement->fetchAll(PDO::FETCH_COLUMN);
        //Son solamente los nombres no el correo como tal
        $destinatarios = $_POST['destinatarios'];
        $postal = $_POST['postal'];
        $cuerpo = $_POST['cuerpoM'];  
        $tema = $_POST['tema'];
        
        $emailValidos = array();   
        foreach($emails as $e) {
            $eb = explode('@', $e); 
            foreach($destinatarios as $d) {
                if($eb[0] == trim($d)) {
                    $emailValidos[] = $e;
                }
            }
        }
        enviarEmail($emailValidos,'asunto',$cuerpo,"./img/$tema/$postal");   
    ?>
</body>
</html>