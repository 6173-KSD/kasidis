<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>กษิดิศ ศรีกงพลี (อาร์ม)</title>
</head>

<body>
<h1>แสดงข้อมูล -- กษิดิศ ศรีกงพลี (อาร์ม)</h1>

<?php
	include("connectdb.php") ;
	$sql = "SELECT * FROM faculty" ;
	$rs = mysqli_query($conn, $sql) ;
	while ($data = mysqli_fetch_array($rs)) {
		echo $data['f_id']."<br>" ;
		echo $data['f_name']."<hr>" ;
	}
	
	mysqli_close($conn) ;
?>

</body>
</html>