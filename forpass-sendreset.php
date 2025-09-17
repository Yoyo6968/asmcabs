<?php
    $email = $_POST["email"];

    $token = bin2hex(random_bytes(16));

    $token_hash = hash("sha256", $token);

    $expiry = date("Y-m-d H:i:s", time() + 60 * 30); 

    $require = require __DIR__ . "/database.php";

    $sql = "UPDATE passenger
            SET reset_token_hash = ?,
                reset_token_expires_at = ?
            WHERE email = ?";

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("sss", $token_hash, $expiry, $email);

    $stmt->execute();

    if ($mysqli->affected_rows){
        require __DIR__ . "/mailer.php";

        $mail -> setFrom("noreply@gmail.com");
        $mail -> addAddress($email);
        $mail -> Subject = "Password Reset Instructions for Your ASMcabs Account";
        $mail -> Body = <<<END
        <h4>Dear ASMcabs user,</h4><br>

        <p>You recently requested to reset your password for your ASMcabs account. To initiate the password reset process, please click on the link below:</p>

        <p><a href="http://localhost/ASMcabs/forpasswordreset.php?token=$token">Click here to reset your password.</a></p><br>


        <p>If you did not request this change, please ignore this email. This link is valid for 30 minutes.</p>

        <p>For security reasons, this link will expire automatically. If you need further assistance, please contact our support team at support@asmcabs.com.</p><br>

        Thank you,<br>
        The ASMcabs Team

        
        
        END;

        try {
            $mail -> send();
        }
        catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }
?>
