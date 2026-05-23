<!-- 6. PHP program to demonstrate string functions -->
<html>
<body>
    <form method="post">   
        Enter a String 1: <input type="text" name="t1"><br><br>   
        Enter a String 2: <input type="text" name="t2"><br><br>   
        <input type="submit" name="submit" value="Submit">   
    </form> 

<?php 

// Check whether the submit button has been clicked
if(isset($_POST['submit'])){

    // Store the value entered in textbox t1 into variable $n1
    $n1 = $_POST['t1'];

    // Store the value entered in textbox t2 into variable $n2
    $n2 = $_POST['t2']; 

    // Convert string1 into lowercase letters
    echo "string1 in lower Case = " . strtolower($n1) . "<br>";

    // Convert string1 into uppercase letters
    echo "string1 in upper Case = " . strtoupper($n1) . "<br>";

    // Convert only the first letter of string1 into uppercase
    echo "string1 First letter Upper Case = " . ucfirst($n1) . "<br>";   

    // Convert only the first letter of string2 into lowercase
    echo "string2 First letter Lower Case = " . lcfirst($n2) . "<br>"; 

    // Reverse the characters of string1
    echo "Reverse of string1 = " . strrev($n1) . "<br>"; 

    // Find and display the length of string2
    echo "Length of string2 = " . strlen($n2) . "<br>"; 

    // Convert the first letter of each word in string1 into uppercase
    echo "Each word Upper Case of string1 = " . ucwords($n1) . "<br>"; 

    // Count the number of words present in string1
    echo "No.of words present in String1 = " . str_word_count($n1) . "<br>";

    // Remove extra spaces from the beginning and end of string1
    echo "String1 after removing extra space = " . trim($n1) . "<br>";  

    // Compare both strings using strcmp()
    // strcmp() returns 0 if both strings are equal
    if (strcmp($n1, $n2) == 0) 
    {   
        // Display message if both strings are equal
        echo "Strings are Equal";   
    }   
    else 
    { 
        // Display message if both strings are not equal
        echo "Strings are Not Equal"; 
    }
}  

?>
</body>
</html>