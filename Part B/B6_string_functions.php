<!--6.	PHP program to demonstrate string functions.-->
<html>
<body>
    <form method="post">   
Enter a  String 1: <input type="text" name="t1"><br><br>   
Enter a  String 2: <input type="text" name="t2"><br><br>   
<input type="submit" name="submit" value="Submit">   
</form> 

<?php 
if(isset($_POST['submit'])){
$n1 = $_POST['t1'];
$n2 = $_POST['t2']; 
echo "string1 in lower Case=".strtolower($n1)."<br>";
echo "string1 in upper Case=".strtoupper($n1)."<br>";
echo "string1 First letter Upper Case=".ucfirst($n1)."<br>";   
echo "string2 First letter Lower Case=".lcfirst($n2)."<br>"; 
echo "Reverse of string1=".strrev($n1)."<br>"; 
echo "Length of string2=".strlen($n2)."<br>"; 
echo "Each word Upper Case of string1=".ucwords($n1)."<br>"; 
echo "No.of words present in String1=".str_word_count($n1)."<br>";
echo "String1 after removing extra space=".trim($n1)."<br>";  

if (strcmp($n1, $n2) == 0) 
{   
    echo "Strings are Equal";   
}   
else 
{ 
    echo "Strings are Not Equal"; 
}
}  
?>
</body>
</html>


