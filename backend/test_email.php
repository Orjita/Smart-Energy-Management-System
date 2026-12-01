<?php

require_once 'mailer.php';

$to = 'jannatulferdousorjita107@gmail.com';

$subject = 'PowerCalc SMTP Test';

$body = "
<h2>PowerCalc SMTP Test</h2>
<p>Your SMTP email system is working.</p>
<p>This is a test email from PowerCalc.</p>
";

if (sendEmail($to, $subject, $body)) {
    echo "Email sent successfully!";
} else {
    echo "Email sending failed. Check SMTP Error above.";
}

?>