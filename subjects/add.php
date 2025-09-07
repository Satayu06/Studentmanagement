<?php require __DIR__ . '/../auth_secure.php'; ?>
<?php
include "../config/db.php";
include "../includes/header.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['SubjectName'];
    $credit = $_POST['Credit'];
    $iselective = $_POST['IsElective'];

    $sql = "INSERT INTO subjects (SubjectName, Credit, IsElective) 
    VALUES ('$name', '$credit', '$iselective')";
    if ($conn->query($sql)) {
        echo "บันทึกข้อมูลเรียบร้อย <a href='index.php'>กลับ</a>";
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}
?>

<h2>เพิ่มวิชาใหม่</h2>
<form method="POST">
    ชื่อวิชา: <input type="text" name="SubjectName" required><br>
    หน่วยกิต: <input type="text" name="Credit" required><br>
    ไม่รู้: <select name="IsElective" required>
        <option value="1">วิชาเลือก</option>
        <option value="0">วิชาบังคับ</option>
    </select>
    <button type="submit">บันทึก</button>
</form>

<?php include "../includes/footer.php"; ?>