<?php
// student_form.php
include("connectdb.php");

// ส่วนเพิ่มข้อมูลลงตาราง student
$msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $s_id = mysqli_real_escape_string($conn, $_POST['s_id']);
    $s_name = mysqli_real_escape_string($conn, $_POST['s_name']);
    $s_address = mysqli_real_escape_string($conn, $_POST['s_address']);
    $s_gpax = mysqli_real_escape_string($conn, $_POST['s_gpax']);
    $f_id = mysqli_real_escape_string($conn, $_POST['f_id']);

    $sql = "INSERT INTO student (s_id, s_name, s_address, s_gpax, f_id) 
            VALUES ('$s_id', '$s_name', '$s_address', '$s_gpax', '$f_id')";
    if (mysqli_query($conn, $sql)) {
        $msg = '<div class="alert alert-success">บันทึกข้อมูลเรียบร้อยแล้ว</div>';
    } else {
        $msg = '<div class="alert alert-danger">เกิดข้อผิดพลาด: ' . mysqli_error($conn) . '</div>';
    }
}

// เพิ่มคณะใหม่ 3 คณะ ถ้ายังไม่มี
$faculties_to_add = [
    'คณะนิติศาสตร์',
    'คณะศึกษาศาสตร์',
    'คณะมนุษยศาสตร์และสังคมศาสตร์'
];
foreach ($faculties_to_add as $fname) {
    $check = mysqli_query($conn, "SELECT * FROM faculty WHERE f_name='$fname'");
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "INSERT INTO faculty (f_name) VALUES ('$fname')");
    }
}

// ดึงคณะทั้งหมด
$result = mysqli_query($conn, "SELECT * FROM faculty ORDER BY f_name ASC");
?>
<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>ฟอร์มเพิ่มข้อมูลนิสิต</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-lg rounded-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">ฟอร์มเพิ่มข้อมูลนิสิต</h4>
        </div>
        <div class="card-body">
            <?= $msg ?>
            <form method="post">
                <div class="mb-3">
                    <label for="s_id" class="form-label">รหัสนิสิต</label>
                    <input type="text" class="form-control" id="s_id" name="s_id" required>
                </div>
                <div class="mb-3">
                    <label for="s_name" class="form-label">ชื่อนิสิต</label>
                    <input type="text" class="form-control" id="s_name" name="s_name" required>
                </div>
                <div class="mb-3">
                    <label for="s_address" class="form-label">ที่อยู่</label>
                    <textarea class="form-control" id="s_address" name="s_address" rows="2" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="s_gpax" class="form-label">GPAX</label>
                    <input type="number" step="0.01" class="form-control" id="s_gpax" name="s_gpax" required>
                </div>
                <div class="mb-3">
                    <label for="f_id" class="form-label">คณะ</label>
                    <select class="form-select" id="f_id" name="f_id" required>
                        <option value="">-- เลือกคณะ --</option>
                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                            <option value="<?= $row['f_id'] ?>"><?= $row['f_name'] ?></option>
                        <?php } ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">บันทึกข้อมูล</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
