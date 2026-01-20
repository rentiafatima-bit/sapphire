<?php
if (isset($_POST['Submit'])) {
 $name = $_REQUEST['name'];
 $email_id = $_REQUEST['email'];
 $subject = $_REQUEST['subject'];
 $message = $_REQUEST['message'];
 $mailto = "test@verdure-ksa.com";
 $subject = "Enquiry from Verdure-ksa.com";
 $from = $email_id;
 $headers = "";
 $headers.= "From: Verdure <" . $from . "> \r\n";
 $headers.= "Reply-To:" . $from . "\r\n" . "X-Mailer: PHP/" . phpversion();
 $message_body = "Name: $name \nEmail: $email_id \nsubject: $subject\nMessage: $message";
 $reponse = mail($mailto, $subject, $message_body, $headers);
 if ($reponse) {
  $subject2 = "Thanks for Contacting Verdure-ksa.com";
  $message_body2 = "Dear $name, \nThank you for contacting us. We have received your Query and we will contact you shortly. \nThanks";
  mail($email_id, $subject2, $message_body2, "From:" . $mailto);
   $msg_display = '<span style="color:green">Successfully sent</span>';
            ?><script>window.location.assign("http://www.verdure-ksa.com/index.html?message=sucess")</script>
  <?php
      }
      else{
            $msg_display = "Error try again...";
            echo $msg_display;
          }
}

?>