<!-- This code exactly as it is, modify the email address and custom messages -->

<?php
$field_name = $_POST['cf_fullname'];
$field_company = $_POST['cf_company'];
$field_email = $_POST['cf_email'];
$field_phone = $_POST['cf_phone'];
$field_message = $_POST['cf_message'];

$mail_to = 'recruiting@iterationlinc.com';
$subject = 'Iterationlinc Query Request'.$field_name;

$body_message = 'From: '.$field_name."\n";
$body_message = 'Company: '.$field_company."\n";
$body_message .= 'E-mail: '.$field_email."\n";
$body_message .= 'Phone: '.$field_phone."\n";
$body_message .= 'Message: '.$field_message;

$headers = 'From: '.$field_email."\r\n";
$headers .= 'Reply-To: '.$field_email."\r\n";

$mail_status = mail($mail_to, $subject, $body_message, $headers);

if ($mail_status) { ?>
	<script language="javascript" type="text/javascript">
		alert('Thank you for contacting Iterationlinc. Our executive account team has received your request and will respond within 1 business day.');
		window.location = 'index.html'; <!-- REDIRECT AFTER SENDING -->
	</script>
<?php
}
else { ?>
	<script language="javascript" type="text/javascript">
		alert('Sorry, your message failed. Please, send an email to recruiting@iterationlinc.com');
		window.location = 'index.html'; <!-- REDIRECT AFTER SENDING -->
	</script>
<?php
}
?>
