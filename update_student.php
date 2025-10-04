<?php
include 'config.php';

$student = null;
$error = null;
$success = null;

// Fetch student details
if (isset($_GET['nic'])) {
    $nic = $_GET['nic'];

    $sql = "SELECT * FROM students WHERE nic = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $nic);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $student = $result->fetch_assoc();
    } else {
        $error = "No student found with this NIC.";
    }
}

// Update student details
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nic = $_POST['nic'];
    $name = $_POST['name'];
    $address = $_POST['address'];
    $tel_no = $_POST['tel_no'];
    $course = $_POST['course'];

    $sql = "UPDATE students SET name = ?, address = ?, tel_no = ?, course = ? WHERE nic = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $address, $tel_no, $course, $nic);

    if ($stmt->execute()) {
        $success = "Student details updated successfully!";
        // Refresh the data
        header("Location: search_student.php");
        exit();
    } else {
        $error = "Error updating student: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="form-container">
        <h2>Update Student</h2>
        <?php
        if ($error) echo "<p style='color: red;'>$error</p>";
        if ($success) echo "<p style='color: green;'>$success</p>";
        ?>
        <?php if ($student): ?>
            <form method="POST" action="">
                <input type="hidden" name="nic" value="<?= $student['nic'] ?>">
                
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="<?= $student['name'] ?>" required>

                <label for="address">Address</label>
                <textarea id="address" name="address" required><?= $student['address'] ?></textarea>

                <label for="tel_no">Telephone Number</label>
                <input type="text" id="tel_no" name="tel_no" value="<?= $student['tel_no'] ?>" required>

                <label for="course">Course</label>
                <input type="text" id="course" name="course" value="<?= $student['course'] ?>" required>

                <button type="submit">Update</button>
            </form>
        <?php else: ?>
            <form method="GET" action="">
                <label for="nic">Enter NIC</label>
                <input type="text" id="nic" name="nic" required>
                <button type="submit">Search</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
