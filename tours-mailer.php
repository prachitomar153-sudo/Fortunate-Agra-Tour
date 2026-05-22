<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/Exception.php';
require 'PHPMailer/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $plink = 'https://fortunateagratours.com/'.$_POST['plink'].'.php';
    $package   = $_POST['package'];
    $name      = $_POST['name'];
    $phone     = $_POST['phone'];
    $email     = $_POST['email'];
    $adults    = $_POST['adults'];
    $children  = $_POST['children'];
    $arrival   = $_POST['arrival'];
    $days      = $_POST['days'];
    $language  = $_POST['language'];
    $country   = $_POST['country'];
    $message   = $_POST['message'];

    // Prepare email body
    $body = "
        <h2>New Tour Enquiry</h2>
        <p><b>Tour Link:</b> $plink</p>
        <p><b>Package:</b> $package</p>
        <p><b>Name:</b> $name</p>
        <p><b>Phone:</b> $phone</p>
        <p><b>Email:</b> $email</p>
        <p><b>No. of Adults:</b> $adults</p>
        <p><b>No. of Children:</b> $children</p>
        <p><b>Date of Arrival:</b> $arrival</p>
        <p><b>No. of Days:</b> $days</p>
        <p><b>Guide Language:</b> $language</p>
        <p><b>Country:</b> $country</p>
        <p><b>Message:</b> $message</p>
    ";

    try {
        $mail = new PHPMailer(true);

        // SMTP settings (use if your server requires SMTP, otherwise you can use isMail())
        $mail->isSMTP();
        $mail->Host       = "smtp.hostinger.com";   // Replace with your SMTP host (example: smtp.gmail.com)
        $mail->SMTPAuth   = true;
        $mail->Username   = "info@fortunateagratours.com"; // Your email
        $mail->Password   = "Fortunate#001";         // Your email password
        $mail->SMTPSecure = "ssl"; 
        $mail->Port       = 465;

        // Sender & recipient
        $mail->setFrom("info@fortunateagratours.com", "Fortunate Agra Tours");
        $mail->addAddress("info@fortunateagratours.com");

        // Email content
        $mail->isHTML(true);
        $mail->Subject = "New Tour Enquiry - $package";
        $mail->Body    = $body;

        if ($mail->send()) { 
			 echo "<script>window.location='https://www.fortunateagratours.com/thanks.php?name=$name';</script>";
        } else {
            echo "<h3 style='color:red;'>Something went wrong. Please try again.or conact us on Whatsapp Number :  +91 8077959277</h3>";
        }

    } catch (Exception $e) {
        echo "Mailer Error: " . $mail->ErrorInfo;
    }
}
?>
