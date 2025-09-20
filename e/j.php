<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>กษิดิศ ศรีกงพลี (อาร์ม)</title>
</head>

<body>
<h1>กษิดิศ ศรีกงพลี (อาร์ม)</h1><br>

<form method="post" action="">
รหัสนิสิต <input type="number" min="2" name="a" autofocus>
<input type="submit" name="Submit" value="OK">
</form>
<hr>

<?php
if (isset($_POST['Submit'])) {
    $id = $_POST['a'];
	echo "รหัสนิสิต: ". $id . "<br>" ;
	$y = substr($id, 0,2);
	echo "<img src='http://202.28.32.211/picture/student/{$y}/{$id}.jpg' width='600'>";
	  
}	
?>


</body>
</html>