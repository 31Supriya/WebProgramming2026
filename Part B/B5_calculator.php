<!--5.	PHP program to implement simple calculator operations.-->
<html>
<body>
<form method="post">
    Number 1:<input type="number" name="num1"><br><br>

    Number 2:<input type="number" name="num2"><br><br>

    <input type="submit" name="add" value="+">
    <input type="submit" name="sub" value="-">
    <input type="submit" name="mul" value="*">
    <input type="submit" name="div" value="/">
    <input type="submit" name="equal" value="=">
</form>
<?php
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $a = $_POST['num1'];
    $b = $_POST['num2'];
    $result = "";

    if(isset($_POST['add']))
        $result = $a + $b;
    elseif(isset($_POST['sub']))
        $result = $a - $b;

    elseif(isset($_POST['mul']))
        $result = $a * $b;

    elseif(isset($_POST['div']))
        $result = $a / $b;

    elseif(isset($_POST['equal']))
        $result = "Press any operator";

    echo "<h3>Result = $result</h3>";
}
?>
</body>
</html>
