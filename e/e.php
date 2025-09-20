<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>กษิดิศ ศรีกงพลี (อาร์ม)</title>
</head>

<body>\
<h1>กษิดิศ ศรีกงพลี (อาร์ม)</h1><br>

<form method="post" action="">
กรอกข้อมูล <input type="text" name="a" autofocus>
<input type="submit" name="Submit" value="OK">
</form>
<hr>

<?php
if (isset($_POST['Submit'])) {
    $a = $_POST['a'];
    if ($a == "dog" or $a == "หมา" || $a == "สุนัข") {
        echo '<img src="1.jpg" width="500">';
    }
	else if ($a == "cat" or $a == "แมว") {
        echo '<img src="2.jpg" width="400">';
    }
	else if ($a == "tiger" || $a == "เสือ" or $a == "เสีย") {
        echo '<img src="3.jpg" width="500">';
    }
}

	
?>


</body>
</html>