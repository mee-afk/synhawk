<?php
require_once("includes/initialize.php");
$usermail = User::get_UseremailAddress_byId(1);
$ccusermail = User::field_by_id(1, 'optional_email');
$sitename = Config::getField('sitename', true);

foreach ($_POST as $key => $val) {
  $$key = $val;
}

if($_POST['action']=="forcomment"):

	foreach($_POST as $key=>$val){$$key=$val;}

  // Convert service array to comma-separated string
    if (!empty($service) && is_array($service)) {
        $service_list = implode(", ", $service);
    } else {
        $service_list = "Not specified";
    }
    $body = '
	<table width="100%" border="0" cellpadding="0" style="font:12px Arial, serif;color:#222;">
	  <tr>
		<td><p>Dear Sir,</p>
		</td>
	  </tr>
	  <tr>
		<td><p><span style="color:#0065B3; font-size:14px; font-weight:bold">Comment message</span><br />
		  The details provided are:</p>
		  <p><strong>Fullname</strong> : '.$name.'<br />		
		  <strong>E-mail Address</strong>: '.$email.'<br />
		  <strong>Country Code</strong>: '.$person_country.'<br />
		  <strong>Contact</strong>: '.$phone.'<br />
		  <strong>Services</strong>: '.$service_list.'<br />
		  <strong>Message</strong>: '.$message.'<br />
		  </p>
		</td>
	  </tr>
	  <tr>
		<td><p>&nbsp;</p>
		<p>Thank you,<br />
		'.$name.'
		</p></td>
	  </tr>
	</table>
	';
 
	/*
	* mail info
	*/

	$mail = new PHPMailer(); // defaults to using php "mail()"
	
	$mail->SetFrom($email, $name);
	$mail->AddReplyTo($email,$name);
	
	$mail->AddAddress($usermail, $sitename);
	// if add extra email address on back end
	if(!empty($ccusermail)){
		$rec = explode(';', $ccusermail);
		if($rec){
			foreach($rec as $row){
				$mail->AddCC($row,$sitename);
			}		
		}
	}
	
	$mail->Subject    = 'Enquiry mail from '.$name;
	
	$mail->MsgHTML($body);
	
	if(!$mail->Send()) {
		echo json_encode(array("action"=>"unsuccess","message"=>"We could not sent your message at the time. Please try again later."));
    
	}else{
		echo json_encode(array("action"=>"success","message"=>"Your message has been successfully sent."));
	}
endif;

if ($_POST['action'] == "fordining"):
  
  $body = '
    <table width="100%" border="0" cellpadding="0" cellspacing="0" style="font-family: Arial, sans-serif; font-size:14px; color:#333; background-color:#f9f9f9; padding:20px;">
        <tr>
            <td align="center" style="padding-bottom:20px;">
                <img src="https://yourdomain.com/logo.png" alt="Company Logo" style="max-height:60px;">
            </td>
        </tr>
        <tr>
            <td>
                <p style="margin-bottom:20px;">Dear Sir,</p>
                <table width="100%" cellpadding="10" cellspacing="0" style="background:#ffffff; border:1px solid #ddd; border-radius:6px;">
                    <tr>
                        <td colspan="2" style="background-color:#0065B3; color:#ffffff; font-size:16px; font-weight:bold; border-top-left-radius:6px; border-top-right-radius:6px;">
                            Online Reservation Inquiry
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding-top:0;">
                            <p style="margin-top:10px; margin-bottom:20px;">The details provided are as follows:</p>
                        </td>
                    </tr>
                    <!--<tr>
                        <td style="font-weight:bold; width:200px;">Event Name</td>
                        <td>' . $event_name . '</td>
                    </tr>-->
                    <tr>
                        <td style="font-weight:bold; width:200px;">Table Name</td>
                        <td>' . $tableName . '</td>
                    </tr>
                    <tr>
                        <td style="font-weight:bold;">Pax</td>
                        <td>' . $pax . '</td>
                    </tr>
                    <tr>
                        <td style="font-weight:bold;">Event Time</td>
                        <td>' . $time . '</td>
                    </tr>
                    <tr>
                        <td style="font-weight:bold;">Event Date</td>
                        <td>' . $date . '</td>
                    </tr>
  ';

  if (!empty($rooms)) {
      $body .= '
                      <tr>
                          <td style="font-weight:bold;">Table for dining?</td>
                          <td>' . $rooms . '</td>
                      </tr>';
  }

  $body .= '
                      <tr>
                          <td style="font-weight:bold;">Name</td>
                          <td>' . $name . '</td>
                      </tr>
                      <tr>
                          <td style="font-weight:bold;">E-mail Address</td>
                          <td>' . $email . '</td>
                      </tr>
                      <tr>
                          <td style="font-weight:bold;">Country</td>
                          <td>' . $person_country . '</td>
                      </tr>
                      <tr>
                          <td style="font-weight:bold;">Phone</td>
                          <td>' . $phone . '</td>
                      </tr>
                      <tr>
                          <td style="font-weight:bold;">Special Requests</td>
                          <td>' . nl2br($special_requests) . '</td>
                      </tr>
                  </table>

                  <p style="margin-top:20px;">Thank you,<br />
                  ' . $name . '</p>
              </td>
          </tr>
      </table>
  ';


  $mail = new PHPMailer();
  $mail->SetFrom($email, $name);
  $mail->AddReplyTo($email, $name);
  $mail->AddAddress($usermail, $sitename);
  if (!empty($ccusermail)) {
      $rec = explode(';', $ccusermail);
      if ($rec) {
          foreach ($rec as $row) {
              $mail->AddCC($row, $sitename);
          }
      }
  }

  $mail->Subject = 'Online Reservation Inquiry mail from ' . $name;
  $mail->MsgHTML($body);

  if (!$mail->Send()) {
      echo json_encode(array("action" => "unsuccess", "message" => "We could not sent your Inquiry at the time. Please try again later."));
      
  } else {
      echo json_encode(array("action" => "success", "message" => "Your Inquiry has been successfully sent."));
  }
endif;

if ($_POST['action'] == "forhalls"):
  // $body = '
  //     <table width="100%" border="0" cellpadding="0" style="font:12px Arial, serif;color:#222;">
  //         <tr>
  //             <td><p>Dear Sir,</p></td>
  //         </tr>
  //         <tr>
  //             <td>
  //                 <p>
  //                     <span style="color:#0065B3; font-size:14px; font-weight:bold">Online Reservation Inquiry message</span><br />
  //                     The details provided are:
  //                 </p>
  //                 <p>
  //                     <!--<strong>Event Date</strong> : ' . $event_name . '<br />		-->
  //                     <strong>Pax</strong> : ' . $hallname . '<br />		
  //                     <strong>Pax</strong> : ' . $pax . '<br />		
  //                     <strong>Event Date</strong> : ' . $event_time . '<br />		
  //                     <strong>Event Date</strong> : ' . $event_date . '<br />		
                      
  // ';
  // if (!empty($rooms)) {
  //     $body .= '<strong>Rooms for the Event?</strong> : ' . $rooms . ' <br />';
  // }
  // $body .= '
  //                     <strong>Name</strong> : ' . $name . '<br />		
  //                     <strong>E-mail Address</strong>: ' . $email . '<br />
  //                     <strong>Phone</strong>: ' . $phone . '<br />
  //                     <strong>Special Requests</strong>: ' . $special_requests . '<br />
  //                 </p>
  //             </td>
  //         </tr>
  //         <tr>
  //             <td>
  //                 <p>Thank you,<br />
  //                 ' . $name . '
  //                 </p>
  //             </td>
  //         </tr>
  //     </table>
  // ';

  $body = '
    <table width="100%" border="0" cellpadding="0" cellspacing="0" style="font-family: Arial, sans-serif; font-size:14px; color:#333; background-color:#f9f9f9; padding:20px;">
      <tr>
          <td align="center" style="padding-bottom:20px;">
              <img src="'. IMAGE_PATH . 'preference/' . $siteRegulars->logo_upload .'" alt="Company Logo" style="max-height:60px;">
          </td>
      </tr>
        <tr>
            <td>
                <p style="margin-bottom:20px;">Dear Sir,</p>
                <table width="100%" cellpadding="10" cellspacing="0" style="background:#ffffff; border:1px solid #ddd; border-radius:6px;">
                    <tr>
                        <td colspan="2" style="background-color:#0065B3; color:#ffffff; font-size:16px; font-weight:bold; border-top-left-radius:6px; border-top-right-radius:6px;">
                            Online Reservation Inquiry
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding-top:0;">
                            <p style="margin-top:10px; margin-bottom:20px;">The details provided are as follows:</p>
                        </td>
                    </tr>
                    <!--<tr>
                        <td style="font-weight:bold; width:200px;">Event Name</td>
                        <td>' . $event_name . '</td>
                    </tr>-->
                    <tr>
                        <td style="font-weight:bold; width:200px;">Hall Name</td>
                        <td>' . $hallname . '</td>
                    </tr>
                    <tr>
                        <td style="font-weight:bold;">Pax</td>
                        <td>' . $pax . '</td>
                    </tr>
                    <tr>
                        <td style="font-weight:bold;">Event Time</td>
                        <td>' . $event_time . '</td>
                    </tr>
                    <tr>
                        <td style="font-weight:bold;">Event Date</td>
                        <td>' . $event_date . '</td>
                    </tr>
  ';

  if (!empty($rooms)) {
      $body .= '
                      <tr>
                          <td style="font-weight:bold;">Rooms for the Event?</td>
                          <td>' . $rooms . '</td>
                      </tr>';
  }

  $body .= '
                      <tr>
                          <td style="font-weight:bold;">Name</td>
                          <td>' . $name . '</td>
                      </tr>
                      <tr>
                          <td style="font-weight:bold;">E-mail Address</td>
                          <td>' . $email . '</td>
                      </tr>
                      <tr>
                          <td style="font-weight:bold;">Country</td>
                          <td>' . $person_country . '</td>
                      </tr>
                      <tr>
                          <td style="font-weight:bold;">Phone</td>
                          <td>' . $phone . '</td>
                      </tr>
                      <tr>
                          <td style="font-weight:bold;">Special Requests</td>
                          <td>' . nl2br($special_requests) . '</td>
                      </tr>
                  </table>

                  <p style="margin-top:20px;">Thank you,<br />
                  ' . $name . '</p>
              </td>
          </tr>
      </table>
  ';


  $mail = new PHPMailer();
  $mail->SetFrom($email, $name);
  $mail->AddReplyTo($email, $name);
  $mail->AddAddress($usermail, $sitename);
  if (!empty($ccusermail)) {
      $rec = explode(';', $ccusermail);
      if ($rec) {
          foreach ($rec as $row) {
              $mail->AddCC($row, $sitename);
          }
      }
  }

  $mail->Subject = 'Online Reservation Inquiry mail from ' . $name;
  $mail->MsgHTML($body);

  if (!$mail->Send()) {
      echo json_encode(array("action" => "unsuccess", "message" => "We could not sent your Inquiry at the time. Please try again later."));
      
  } else {
      echo json_encode(array("action" => "success", "message" => "Your Inquiry has been successfully sent."));
  }
endif;


?>