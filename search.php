<?php
include "db.php";

$q=$_GET['q'];

$sql="SELECT * FROM items WHERE name LIKE '%$q%'";

$result=$conn->query($sql);

while($row=$result->fetch_assoc()){
echo $row['name']."<br>";
}
?>