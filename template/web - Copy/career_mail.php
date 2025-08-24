<?php
require_once("class.phpmailer.php");

$usermail = "info@templebellnepal.com";
$sitename = "Temple Bell";
$ccusermail = "";


foreach ($_REQUEST as $key => $val) {
    $$key = $val;
}

$body = '
	<table width="100%" border="0" cellpadding="0" style="font:12px Arial, serif;color:#222;">
	  <tr>
		<td><p>Dear Sir,</p>
		</td>
	  </tr>
	  <tr>
		<td><p><span style="color:#0065B3; font-size:14px; font-weight:bold">Application mail</span><br />
		  The details provided by the applicant are:</p>
		  <p><strong>Fullname</strong> : ' . $name . '<br />		
		  <strong>E-mail Address</strong>: ' . $email . '<br />
		  <strong>Message</strong>: ' . $message . '<br />
		  <strong>RESUME</strong>: ' . $fileArrayname . '<br/>
		  
		 
		  </p>
		</td>
	  </tr>
	  <tr>
		<td><p>&nbsp;</p>
		<p>Thank you,<br />
		' . $name . '
		</p></td>
	  </tr>
	</table>
	';


if ($_POST['action'] == "forcareer"):
    $mail = new PHPMailer(); // defaults to using php "mail()"
    
    $mail->SetFrom($email, $name);
    $mail->AddReplyTo($email, $name);
    
    // Server settings
    // $mail->isSMTP();                                                                        // Send using SMTP
    // $mail->Host       = 'mail.templebellnepal.com';                                        // SMTP server (Roundcube's SMTP)
    // $mail->SMTPAuth   =  true;                                                            // Enable SMTP authentication
    // $mail->Username   = "smtp@templebellnepal.com";                                       // SMTP username (your Roundcube email)
    // $mail->Password   = "g%CMt-QK&]r1";                                                 // SMTP password (your Roundcube email password)
    // $mail->SMTPSecure = "tls";                                                         // Enable TLS encryption
    // $mail->Port       = "587";                                                          // TCP port for TLS


    $mail->AddAddress($usermail, $sitename);
    
    // if add extra email address on back end
    if (!empty($ccusermail)) {
        $rec = explode(';', $ccusermail);
        if ($rec) {
            foreach ($rec as $row) {
                // $mail->AddCC($row, $sitename);
            }
        }
    }
    
    $mail->addAttachment('/home/acehotel/templebellnepal.com/project/career/'.$fileArrayname, $fileArrayname);

    $mail->Subject = 'Application mail from ' . $name;

    $mail->MsgHTML($body);

    if (!$mail->Send()) {
        echo json_encode(array("action" => "unsuccess", "message" => "We could not send your application at this time. Please try again later."));
    } else {
        echo json_encode(array("action" => "success", "message" => "Your application has been successfully submitted."));
    }
endif;
