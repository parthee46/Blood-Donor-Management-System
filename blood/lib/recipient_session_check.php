<?php
if(!isset($_SESSION['recipient_id']) || $_SESSION['user_type'] != 'recipient')
{
    header("Location: recipient_login.php");
    exit;
}
?>