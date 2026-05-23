<!--welcome.php -->

<?php   
if(isset($_POST[“submit”])){
$name=$_POST["name"];   $password=$_POST["password"];
echo "<h1>Welcome: $name, your password is: $password</h1>";   
}
?>   