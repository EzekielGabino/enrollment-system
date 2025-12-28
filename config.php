<?php
 $conn = new mysqli("localhost", "root", "", "enrollment");

 if($conn -> error){
    die("Error".$conn -> connect_error);
 }
?>