<?php require __DIR__ . '/../auth_secure.php'; ?>
<?php
include "../config/db.php";
include "../includes/header.php";

if (!isset($_GET['id'])) {
    die("ไม่พบวิชา");
}

$id = (int)$_GET['id']; // ป้องกัน SQL injection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['SubjectName'];
    $credit = $_POST['Credit'];
    $iselective = $_POST['IsElective'];

    $sql = "UPDATE subjects 
            SET SubjectName='$name', Credit='$credit', IsElective='$iselective' 
            WHERE SubjectID=$id";

    if ($conn->query($sql)) {
        echo "แก้ไขข้อมูลเรียบร้อย <a href='index.php'>กลับ</a>";
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
} else {
    $sql = "SELECT * FROM subjects WHERE SubjectID=$id";
    $result = $conn->query($sql);
    if ($result->num_rows == 0) {
        die("ไม่พบข้อมูลวิชาที่ต้องการแก้ไข");
    }

    $subject = $result->fetch_assoc();
}
?>

<h2>แก้ไขข้อมูลวิชา</h2>
<form method="POST">
    ชื่อวิชา: <input type="text" name="SubjectName" 
        value="<?= htmlspecialchars($subject['SubjectName']) ?>" required><br>
    หน่วยกิต: <input type="text" name="Credit" 
        value="<?= htmlspecialchars($subject['Credit']) ?>"><br>
    เป็นวิชาเลือกหรือไม่:
    <select name="IsElective" required>
        <option value="1" <?= ($subject['IsElective'] == "1") ? "selected" : "" ?>>วิชาเลือก</option>
        <option value="0" <?= ($subject['IsElective'] == "0") ? "selected" : "" ?>>วิชาบังคับ</option>
    </select>
    <br>
    <button type="submit">บันทึกการแก้ไข</button>
</form>

<?php include "../includes/footer.php"; ?>
