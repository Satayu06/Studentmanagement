<?php require __DIR__ . '/../auth_secure.php'; ?><?php require __DIR__ . '/../auth_secure.php'; ?>
<?php
include "../config/db.php";
include "../includes/header.php";

// ดึงข้อมูลนักเรียนและวิชาเพื่อทำ dropdown
$students = $conn->query("SELECT StudentID, FullName FROM students ORDER BY FullName ASC");
$subjects = $conn->query("SELECT SubjectID, SubjectName FROM subjects ORDER BY SubjectName ASC");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $studentID = $_POST['student_id'];
    $subjectID = $_POST['subject_id'];
    $enrollDate = $_POST['enroll_date'];

    $sql = "INSERT INTO enrollments (StudentID, SubjectID, EnrollDate) 
            VALUES ('$studentID', '$subjectID', '$enrollDate')";

    if ($conn->query($sql)) {
        echo "บันทึกข้อมูลเรียบร้อย <a href='index.php'>กลับไปหน้ารายการลงทะเบียน</a>";
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}
?>

<h2>เพิ่มการลงทะเบียนใหม่</h2>
<form method="POST">
    นักเรียน:
    <select name="student_id" required>
        <option value="">-- เลือกนักเรียน --</option>
        <?php while ($row = $students->fetch_assoc()): ?>
            <option value="<?= $row['StudentID']; ?>"><?= htmlspecialchars($row['FullName']); ?></option>
        <?php endwhile; ?>
    </select><br>

    วิชา:
    <select name="subject_id" required>
        <option value="">-- เลือกวิชา --</option>
        <?php while ($row = $subjects->fetch_assoc()): ?>
            <option value="<?= $row['SubjectID']; ?>"><?= htmlspecialchars($row['SubjectName']); ?></option>
        <?php endwhile; ?>
    </select><br>

    วันที่ลงทะเบียน: <input type="date" name="enroll_date" value="<?= date('Y-m-d'); ?>" required><br>

    <button type="submit">บันทึก</button>
</form>

<?php include "../includes/footer.php"; ?>