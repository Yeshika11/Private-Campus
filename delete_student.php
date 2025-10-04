<?php
include 'config.php';

$error = null;
$success = null;

// Handle deletion
if (isset($_GET['nic'])) {
    $nic = $_GET['nic'];

    $sql = "DELETE FROM students WHERE nic = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $nic);

    if ($stmt->execute()) {
        $success = "Student deleted successfully!";
    } else {
        $error = "Error deleting student: " . $conn->error;
    }
}

// Fetch all students
$sql = "SELECT * FROM students";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="form-container">
        <h2>Delete Student</h2>
        <?php
        if ($error) echo "<p style='color: red;'>$error</p>";
        if ($success) echo "<p style='color: green;'>$success</p>";
        ?>
        <table>
            <thead>
                <tr>
                    <th>NIC</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['nic'] ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['course'] ?></td>
                        <td>
                            <a href="delete_student.php?nic=<?= $row['nic'] ?>" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
