<?php
include 'config.php';

$student = null;
$error = null;
$success = null;

// Handle deletion
if (isset($_POST['delete_nic'])) {
    $nic = $_POST['delete_nic'];

    $sql = "DELETE FROM students WHERE nic = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $nic);

    if ($stmt->execute()) {
        $success = "Student deleted successfully!";
    } else {
        $error = "Error deleting student: " . $conn->error;
    }
}

// Handle search
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nic'])) {
    $nic = $_POST['nic'];

    // Query the database for the student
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

// Fetch all students (for delete table)
$sql = "SELECT * FROM students";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search and Manage Student</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="form-container">
        <h2>Search and Manage Student</h2>

        <!-- Search Form -->
        <form method="POST" action="">
            <label for="nic">Enter NIC</label>
            <input type="text" id="nic" name="nic" required>
            <button type="submit">Search</button>
        </form>

        

        <!-- Display Errors or Success -->
        <?php
        if ($error) {
            echo "<p style='color: red;'>$error</p>";
        } elseif ($student) {
            echo "<div class='student-details'>
                    <h3>Student Details</h3>
                    <p><strong>Name:</strong> {$student['name']}</p>
                    <p><strong>Address:</strong> {$student['address']}</p>
                    <p><strong>Telephone:</strong> {$student['tel_no']}</p>
                    <p><strong>Course:</strong> {$student['course']}</p>
                        <div class='inline-buttons'>
                        <!-- Update Button -->
                        <a href='update_student.php?nic={$student['nic']}'>
                            <button type='button' class='update-btn'>Update Student</button>
                        </a>
                        <!-- Delete Button -->
                        <form method='POST' action='' onsubmit=\"return confirm('Are you sure you want to delete this student?');\">
                            <input type='hidden' name='delete_nic' value='{$student['nic']}'>
                            <button type='submit' class='delete-btn'>Delete Student</button>
                        </form>
                                        
                                    </div>
                </div>";
        }
        ?>
        <!-- Register Student Button -->
        <div>
            <a href="register_student.php">
                Register New Student
            </a>
        </div>

        
    </div>
</body>
</html>
