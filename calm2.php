<html>
<link href="https://googleapis.com" rel="stylesheet">
<head>
<title> web page in php </title>
</head>
<body style="
    background-image: url('snowy,jpg.jpg'); 
    background-size: cover; 
    background-position: center; 
    background-attachment: fixed;
    background-color: skyblue; /* Falls back to blue if image fails to load */
    font-family: Roboto;
">

<br>
</br>
<h2 style = " color: red; " >here we go </h2>
<form method = "post" action= "">
<label for = "name" > type number  </label>
<input type = "number" name = "num1" required>
 <select name = "operator">
 <option value = "add">+</option>
  <option value = "substract">-</option>
   <option value = "multiply">*</option>
    <option value = "divide">/</option>
</select>
<input type = "number" name = "num2" required>
<button type = "submit" name = "calculate" >calculate </button>

</form>
<?php 
echo "<script>alert('Welcome to our website!');</script>";
session_start();
if (isset($_SESSION['count_visit'])){
	$_SESSION['count_visit']++;
}
else {
	$_SESSION['count_visit'] = 1;
}
echo "u visitied the page {$_SESSION['count_visit']}";
echo " times";

if (isset($_POST['calculate'])) {
    $n1 = $_POST['num1'];
	$n2 = $_POST['num2'];
    switch ($_POST['operator']) {
        case "add": $res = $n1 + $n2; break;
        case "substract": $res = $n1 - $n2; break;
        case "multiply": $res = $n1 * $n2; break;
        case "divide": $res = ($n2 != 0) ? $n1 / $n2 : "Error"; break;
    }
    echo "<h3 >Result: $res</h3>";
}
?>
</body>
</html>








	