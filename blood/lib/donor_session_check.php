<?php
if(!isset($_SESSION['donor_id']) || $_SESSION['user_type'] != 'donor')
{
    header("Location: donor_login.php");
    exit;
}
?>