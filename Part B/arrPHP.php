<!-- 7. PHP program to demonstrate different array manipulation function -->
<html>
<body>

<?php

// Create an initial indexed array with fruit names
$fruits = ["Apple","Banana","Mango"];

// Display heading for original array
echo "<h3>Original Array</h3>";

// Print the contents of the array
print_r($fruits);

// Count total number of elements in the array
echo "<br><br>Total Elements: " . count($fruits);

// Add a new element at the end of the array
array_push($fruits,"Orange");

// Display array after adding new element
echo "<br><br>After array_push(): ";
print_r($fruits);

// Remove the last element from the array
array_pop($fruits);

// Display array after removing last element
echo "<br><br>After array_pop(): ";
print_r($fruits);

// Add a new element at the beginning of the array
array_unshift($fruits,"Pineapple");

// Display array after adding first element
echo "<br><br>After array_unshift(): ";
print_r($fruits);

// Remove the first element from the array
array_shift($fruits);

// Display array after removing first element
echo "<br><br>After array_shift(): ";
print_r($fruits);

// Sort the array in ascending order
sort($fruits);

// Display sorted array
echo "<br><br>After sort(): ";
print_r($fruits);

// Sort the array in descending order
rsort($fruits);

// Display reverse sorted array
echo "<br><br>After rsort(): ";
print_r($fruits);

// Convert array elements into a single string separated by commas
$string = implode(", ",$fruits);

// Display string after implode
echo "<br><br>After implode(): " . $string;

// Convert string back into array using comma as separator
$newArray = explode(", ",$string);

// Display array after explode
echo "<br><br>After explode(): ";
print_r($newArray);

// Create another array with more fruits
$moreFruits = ["Grapes","Papaya"];

// Merge both arrays into one array
$merged = array_merge($fruits,$moreFruits);

// Display merged array
echo "<br><br>After array_merge(): ";
print_r($merged);

// Check whether "Apple" exists in merged array
if(in_array("Apple",$merged))
{
    // If found, display success message
    echo "<br><br>Apple exists in array";
}
else
{
    // If not found, display failure message
    echo "<br><br>Apple not found";
}

// Get all keys of merged array
$keys = array_keys($merged);

// Display array keys
echo "<br><br>Array Keys: ";
print_r($keys);

// Get all values of merged array
$values = array_values($merged);

// Display array values
echo "<br><br>Array Values: ";
print_r($values);

?>

</body>
</html>