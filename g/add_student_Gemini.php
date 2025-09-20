<?php
// กำหนดให้แสดงข้อผิดพลาดทั้งหมดสำหรับการแก้ไขปัญหา
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ตรวจสอบว่าไฟล์เชื่อมต่อฐานข้อมูลมีอยู่หรือไม่
if (file_exists('connectdb.php')) {
    include 'connectdb.php';
} else {
    die("Error: ไม่พบไฟล์ connectdb.php กรุณาตรวจสอบว่าไฟล์ดังกล่าวอยู่ในไดเรกทอรีเดียวกัน");
}

$message = ''; // ตัวแปรสำหรับเก็บข้อความแจ้งเตือนผู้ใช้

// ตรวจสอบว่าฟอร์มถูกส่งมาด้วยเมธอด POST หรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับข้อมูลจากฟอร์มและทำความสะอาด
    $s_id = trim($_POST['s_id']);
    $s_name = trim($_POST['s_name']);
    $s_address = trim($_POST['s_address']);
    $s_gpax = floatval($_POST['s_gpax']);
    $f_id = intval($_POST['f_id']);

    // ตรวจสอบว่าข้อมูลที่จำเป็นครบถ้วนหรือไม่
    if (!empty($s_id) && !empty($s_name) && !empty($s_address) && !empty($f_id) && $s_gpax >= 0) {
        // เตรียมคำสั่ง SQL แบบ PreparedStatement เพื่อป้องกัน SQL Injection
        $sql = "INSERT INTO student (s_id, s_name, s_address, s_gpax, f_id) VALUES (?, ?, ?, ?, ?)";
        
        // เตรียม statement
        if ($stmt = $conn->prepare($sql)) {
            // ผูกค่าตัวแปรเข้ากับ placeholder
            $stmt->bind_param("sssdi", $s_id, $s_name, $s_address, $s_gpax, $f_id);
            
            // ประมวลผลและตรวจสอบผลลัพธ์
            if ($stmt->execute()) {
                $message = "<div class='alert alert-success mt-3'>เพิ่มข้อมูลนิสิตสำเร็จแล้ว!</div>";
                // ล้างข้อมูลในฟอร์มหลังจากเพิ่มสำเร็จ
                $_POST = array();
            } else {
                $message = "<div class='alert alert-danger mt-3'>เกิดข้อผิดพลาดในการเพิ่มข้อมูล: " . $stmt->error . "</div>";
            }
            $stmt->close();
        } else {
            $message = "<div class='alert alert-danger mt-3'>เกิดข้อผิดพลาดในการเตรียมคำสั่ง SQL: " . $conn->error . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning mt-3'>กรุณากรอกข้อมูลให้ครบถ้วนและถูกต้อง</div>";
    }
}

// ดึงข้อมูลคณะจากฐานข้อมูลเพื่อใช้ใน Dropdown List
$faculty_sql = "SELECT f_id, f_name FROM faculty ORDER BY f_name";
$faculty_result = mysqli_query($conn, $faculty_sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แบบฟอร์มเพิ่มข้อมูลนิสิต</title>
    <!-- Google Fonts - Sarabun -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ96j3p6K29W+dC+M4G4d42+k4B9g0E+40s3bW4p7/6g77V6p6y+v2q/6Fw+Ww==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Bootstrap CSS v5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            background: linear-gradient(135deg, #e0eafc, #cfdef3);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border-radius: 1.25rem;
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #007bff;
            color: white;
            border-radius: 1.25rem 1.25rem 0 0;
            text-align: center;
            padding: 1.5rem;
        }
        .card-title {
            font-weight: 700;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 123, 255, 0.3);
        }
        .form-control, .form-select {
            border-radius: 0.5rem;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title mb-0">
                        <i class="fas fa-user-plus me-2"></i>
                        แบบฟอร์มเพิ่มข้อมูลนิสิต
                    </h2>
                </div>
                <div class="card-body p-4">
                    <?php echo $message; // แสดงข้อความแจ้งเตือน ?>
                    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                        <div class="mb-3">
                            <label for="s_id" class="form-label">รหัสประจำตัวนิสิต</label>
                            <input type="text" class="form-control" id="s_id" name="s_id" required value="<?php echo htmlspecialchars($_POST['s_id'] ?? ''); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="s_name" class="form-label">ชื่อ-นามสกุล</label>
                            <input type="text" class="form-control" id="s_name" name="s_name" required value="<?php echo htmlspecialchars($_POST['s_name'] ?? ''); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="s_address" class="form-label">ที่อยู่</label>
                            <textarea class="form-control" id="s_address" name="s_address" rows="3" required><?php echo htmlspecialchars($_POST['s_address'] ?? ''); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="s_gpax" class="form-label">GPAX</label>
                            <input type="number" step="0.01" class="form-control" id="s_gpax" name="s_gpax" min="0.00" max="4.00" required value="<?php echo htmlspecialchars($_POST['s_gpax'] ?? ''); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="f_id" class="form-label">คณะ</label>
                            <select class="form-select" id="f_id" name="f_id" required>
                                <option value="" disabled selected>เลือกคณะ...</option>
                                <?php
                                // วนลูปเพื่อแสดงรายการคณะจากฐานข้อมูล
                                while ($row = mysqli_fetch_assoc($faculty_result)) {
                                    $selected = (isset($_POST['f_id']) && $_POST['f_id'] == $row['f_id']) ? 'selected' : '';
                                    echo "<option value='{$row['f_id']}' {$selected}>{$row['f_name']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">บันทึกข้อมูล</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-YvpcrYf0tY3lHB60NNWj346K2pB6Kj7G0UeQ4/qg2N2QoW7oK+7rW1zJzV+R5Z8zLzZzM2A6zVwQo4h/o" crossorigin="anonymous"></script>

</body>
</html>
<?php
// ปิดการเชื่อมต่อฐานข้อมูล
$conn->close();
?>
