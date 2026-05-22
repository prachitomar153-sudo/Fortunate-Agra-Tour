<?php

$plink = 'https://fortunateagratours.com/';
$package = 'Custom Tour Package';
$name = $_POST['fname'].''.$_POST['lname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$enquiry = $_POST['message'];

include('./mailer/mailer.php');

header('location:thanks.php?name='.$name);

exit();

?>