<?php require __DIR__ . '/../auth_secure.php'; ?>
<?php
include "../config/db.php";
include "../includes/header.php";

$sql = "
SELECT 
    e.EnrollmentID,
    s.FullName AS FullName,
    sub.SubjectName AS SubjectName,
    e.EnrollDate
FROM enrollments e
JOIN students s ON e.StudentID = s.StudentID
JOIN subjects sub ON e.SubjectID = sub.SubjectID
ORDER BY e.EnrollmentID ASC
";
$result = $conn->query($sql);
?>

<h2>ข้อมูลการลงทะเบียนเรียน</h2>
<a href="add.php">+ เพิ่มการลงทะเบียนใหม่</a>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>ชื่อนักเรียน</th>
        <th>ชื่อวิชา</th>
        <th>วันที่ลงทะเบียน</th>
        <th>จัดการ</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['EnrollmentID']; ?></td>
            <td><?= htmlspecialchars($row['FullName']); ?></td>
            <td><?= htmlspecialchars($row['SubjectName']); ?></td>
            <td><?= $row['EnrollDate']; ?></td>
            <td>
                <a href="edit.php?id=<?= $row['EnrollmentID']; ?>">แก้ไข</a>
                <a href="delete.php?id=<?= $row['EnrollmentID']; ?>"
                    onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบ?');">ลบ</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<?php include "../includes/footer.php"; ?>