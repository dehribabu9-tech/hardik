 <?php
$conn = mysqli_connect("localhost", "root", "", "love");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}
?>