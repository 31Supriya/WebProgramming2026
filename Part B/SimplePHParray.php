<!-- 7. PHP program to demonstrate important array manipulation functions -->
<html>
<body>

<?php

// Create an initial array with three fruit names
$fruits = ["Apple","Banana","Mango"];

// Display heading for the original array
echo "<h3>Original Array</h3>";

// Print all elements of the array
print_r($fruits);

// count() → counts the total number of elements present in the array
echo "<br><br>Total Elements: " . count($fruits);

// array_push() → adds one element at the end of the array
array_push($fruits,"Orange");

// Display array after adding element
echo "<br><br>After array_push(): ";
print_r($fruits);

// array_pop() → removes the last element from the array
array_pop($fruits);

// Display array after removing last element
echo "<br><br>After array_pop(): ";
print_r($fruits);

// sort() → arranges the array elements in ascending order
sort($fruits);

// Display sorted array
echo "<br><br>After sort(): ";
print_r($fruits);

// implode() → converts array elements into a single string
$string = implode(", ",$fruits);

// Display string
echo "<br><br>After implode(): " . $string;

// explode() → converts string back into an array
$newArray = explode(", ",$string);

// Display array
echo "<br><br>After explode(): ";
print_r($newArray);

// in_array() → checks whether a value exists in the array
if(in_array("Apple",$newArray))
{
    echo "<br><br>Apple exists in array";
}
else
{
    echo "<br><br>Apple not found";
}

?>

</body>
</html>