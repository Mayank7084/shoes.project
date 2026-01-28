<?php
$name = $_POST['name'];
$email = $_POST['email'];
$texts = $_POST['textarea'];

$conn = mysqli_connect("localhost","root","","php2.o");
$ins = "insert into shoestbl(name,email,textarea) values('$name','$email','$texts')";
$query = mysqli_query($conn,$ins);
if($query){
    echo "Enquery save";
}
else{
    echo " Enquery not save";
    exit();
}
?>