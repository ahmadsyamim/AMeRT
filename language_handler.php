<?php
//session_start();

if (!isset($_SESSION['lang'])) 
{
    $_SESSION['lang'] = 'en'; // default language
}

if (isset($_GET['lang'])) 
{
    $_SESSION['lang'] = $_GET['lang'];
    header("Location: " . $_SERVER['PHP_SELF']); // reload page without query string
    exit();
}

// include language file
include("lang_" . $_SESSION['lang'] . ".php");
?>
