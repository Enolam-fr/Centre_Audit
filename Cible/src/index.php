<?php
session_start();
if($_COOKIE["pseudo"]){
    echo "<h1> " . $_COOKIE['pseudo'] . "</h1>";
}



?>

