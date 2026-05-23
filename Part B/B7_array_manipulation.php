<!-- 7. PHP program to demonstrate different array manipulation function -->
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

// array_push() → adds one or more elements at the end of the array
array_push($fruits,"Orange");

// Display array after adding element at the end
echo "<br><br>After array_push(): ";
print_r($fruits);

// array_pop() → removes the last element from the array
array_pop($fruits);

// Display array after removing last element
echo "<br><br>After array_pop(): ";
print_r($fruits);

// array_unshift() → adds one or more elements at the beginning of the array
array_unshift($fruits,"Pineapple");

// Display array after adding element at the beginning
echo "<br><br>After array_unshift(): ";
print_r($fruits);

// array_shift() → removes the first element from the array
array_shift($fruits);

// Display array after removing first element
echo "<br><br>After array_shift(): ";
print_r($fruits);

// sort() → arranges the array elements in ascending order
sort($fruits);

// Display array after sorting in ascending order
echo "<br><br>After sort(): ";
print_r($fruits);

// rsort() → arranges the array elements in descending order
rsort($fruits);

// Display array after sorting in descending order
echo "<br><br>After rsort(): ";
print_r($fruits);

// implode() → converts array elements into a single string using a separator
$string = implode(", ",$fruits);

// Display string after converting array into string
echo "<br><br>After implode(): " . $string;

// explode() → converts a string back into an array using a separator
$newArray = explode(", ",$string);

// Display array after converting string into array
echo "<br><br>After explode(): ";
print_r($newArray);

// Create another array with additional fruits
$moreFruits = ["Grapes","Papaya"];

// array_merge() → combines two or more arrays into one array
$merged = array_merge($fruits,$moreFruits);

// Display merged array
echo "<br><br>After array_merge(): ";
print_r($merged);

// in_array() → checks whether a specific value exists in the array
if(in_array("Apple",$merged))
{
    // If value exists, display success message
    echo "<br><br>Apple exists in array";
}
else
{
    // If value does not exist, display failure message
    echo "<br><br>Apple not found";
}

// array_keys() → returns all the keys/indexes of the array
$keys = array_keys($merged);

// Display array keys
echo "<br><br>Array Keys: ";
print_r($keys);

// array_values() → returns all the values of the array
$values = array_values($merged);

// Display array values
echo "<br><br>Array Values: ";
print_r($values);

?>

</body>
</html>