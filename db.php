<?php
$conn = new mysqli("localhost","root","","search_system");

if($conn->connect_error){
die("Connection Failed: ".$conn->connect_error);
}
?>