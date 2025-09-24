<?php 

//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
require 'php/PHPMailer/class.phpmailer.php';
require 'php/PHPMailer/class.smtp.php';

$senderName = $_POST['yourname'];
$senderBusiness = $_POST['businessname'];
$senderEmail = $_POST['emailaddress'];
$senderPhone = $_POST['phonenumber'];
$senderState = $_POST['state'];
$senderService = $_POST['service'];
$senderMessage= $_POST['message'];

//$from = "info@dcedtualumni.org";
//$from = $_POST['emailaddress'];
$mail = new PHPMailer(true); //New instance, with exceptions enabled
$mail->SMTPOptions = array(
'ssl' => array(
'verify_peer' => false,
'verify_peer_name' => false,
'allow_self_signed' => true
)
);

$bodyAdmin ='';
		$bodyAdmin .='<h4>Hello Admin,</h4>';
		$bodyAdmin .='<strong>Name: </strong>'.$senderName;
		$bodyAdmin .='<br>';
		$bodyAdmin .='<strong>Business Name: </strong>'.$senderBusiness;
		$bodyAdmin .='<br>';
		$bodyAdmin .='<strong>Email: </strong>'.$senderEmail;
		$bodyAdmin .='<br>';
		$bodyAdmin .='<strong>Phone: </strong>'.$senderPhone;
		$bodyAdmin .='<br>';
		$bodyAdmin .='<strong>State: </strong>'.$senderState;
		$bodyAdmin .='<br>';
		$bodyAdmin .='<strong>Service: </strong>'.$senderService;
		$bodyAdmin .='<br>';
		$bodyAdmin .= nl2br($senderMessage).'<br>';
		// send email to admin		
		try {
		    $mail->isSMTP();
		    $mail->SMTPAuth   = true;
		    $mail->SMTPSecure = 'tls';
		    $mail->Host       = "netsol-imap-oxcs.hostingplatform.com";
		    $mail->Port       = 587;
		    $mail->Username   = "hello@timessquaretech.nyc";
		    $mail->Password   = "Tst@20252025#%";

		    // Always send from your authenticated email
		    $mail->setFrom("hello@timessquaretech.nyc", "Website Contact");
		    $mail->addReplyTo($senderEmail, $senderName);

		    $mail->addAddress("info@timessquaretech.nyc");
		    //$mail->addBCC("sanjvarya@gmail.com");

		    $mail->Subject = "A New Request from $senderName";
		    $mail->isHTML(true);
		    $mail->Body = $bodyAdmin;
		    $mail->AltBody = strip_tags($bodyAdmin);

		    if ($mail->send()) {
		        echo '<div class="alert alert-success">Thank you. We will contact you shortly.</div>';
		    } else {
		        echo '<div class="alert alert-danger">Mailer Error: ' . $mail->ErrorInfo . '</div>';
		    }
		} catch (Exception $e) {
		    echo '<div class="alert alert-danger">Message could not be sent. Error: ' . $mail->ErrorInfo . '</div>';
		}
?>
