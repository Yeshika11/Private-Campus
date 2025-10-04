<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nic = $_POST['nic'];
    $name = $_POST['name'];
    $address = $_POST['address'];
    $tel_no = $_POST['tel_no'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    // Check if NIC already exists
    $sql = "SELECT * FROM students WHERE nic = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $nic);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $error = "A student with this NIC already exists!";
    } else {
        // Insert new student
        $sql = "INSERT INTO students (nic, name, address, tel_no,email, course) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $nic, $name, $address, $tel_no,$email, $course);

        if ($stmt->execute()) {
            $success = "Student registered successfully!";
        } else {
            $error = "Error registering student: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Student</title>
    <link rel="stylesheet" href="./styles.css">
</head>
<body>
    <div class="form-container">
        <h2>Register Student</h2>
        <?php
        if (isset($error)) echo "<p style='color: red;'>$error</p>";
        if (isset($success)) echo "<p style='color: green;'>$success</p>";
        ?>
        <form method="POST" action="">
            <label for="nic">NIC</label>
            <input type="text" id="nic" name="nic" required>

            <label for="name">Name</label>
            <input type="text" id="name" name="name" required>

            <label for="address">Address</label>
            <textarea id="address" name="address" required></textarea>

            <label for="tel_no">Telephone Number</label>
            <input type="text" id="tel_no" name="tel_no" required>

            <label for="email">Email</label>
            <input type="text" id="email" name="email" required>


            <label for="course">Course</label>
            <input type="text" id="course" name="course" required>

            <button type="submit">Register</button>
        </form>
        <!-- Search Student Button -->
        <div>
            <a href="search_student.php">
                Manage Student
            </a>
        </div>
    </div>
</body>
</html>
