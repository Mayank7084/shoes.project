<?php 
$userid = $_REQUEST['id'];
$conn = mysqli_connect("localhost","root","","php2.o");
$del = "delete from shoestbl where id='$userid'";
$query = mysqli_query($conn,$del);
if($query){
    echo "data delete";
} else{
    echo "data not delete";
    exit();
}
?>