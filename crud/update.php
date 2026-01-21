<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update STUDENT</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include '../header.php'; ?>
    <h1>Update STUDENT</h1>
    <?php
    include '../db.php';
    if (isset($_GET['student_id'])) {
        $student_id = $_GET['student_id'];

        $sql = "SELECT * FROM students WHERE student_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
        } else {
            echo "<p>Student not found.</p>";
            exit;
        }

        $stmt->close();
    }
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        include '../db.php';
        function validates($data) {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }
        if (empty($_POST['first_name'])) {
            $first_name_error = "First name is required.";
        } else {
            $first_name = validates($_POST['first_name']);
        }

        if (empty($_POST['last_name'])) {
            $last_name_error = "Last name is required.";
        } else {
            $last_name = validates($_POST['last_name']);
        }

        if (empty($_POST['date_of_birth'])) {
            $date_of_birth_error = "Date of birth is required.";
        } else {
            $date_of_birth = validates($_POST['date_of_birth']);
        }

        if (empty($_POST['gender'])) {
            $gender_error = "Gender is required.";
        } else {
            $gender = validates($_POST['gender']);
        }

        if (empty($_POST['email'])) {
            $email_error = "Email is required.";
        } else {
            $email = validates($_POST['email']);
        }

        if (empty($_POST['phone_number'])) {
            $phone_number_error = "Phone number is required.";
        } else {
            $phone_number = validates($_POST['phone_number']);
        }

        if (!isset($first_name_error) && !isset($last_name_error) && !isset($date_of_birth_error) && !isset($gender_error) && !isset($email_error) && !isset($phone_number_error)) {

            $sql = "UPDATE students SET first_name=?, last_name=?, date_of_birth=?, gender=?, email=?, phone_number=? WHERE student_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssi", $first_name, $last_name, $date_of_birth, $gender, $email, $phone_number, $student_id);


            if ($stmt->execute()) {
                header('Location: ../index.php');
                exit;
            } else {
                echo "<p>Error updating student: " . $conn->error . "</p>";
            }

            $stmt->close();
        }
    }
    ?>
    <form method="POST" action="">
        <label for="first_name">First Name:</label>
        <input type="text" id="first_name" name="first_name" value="<?php echo $row['first_name']; ?>"><br><br>

        <label for="last_name">Last Name:</label>
        <input type="text" id="last_name" name="last_name" value="<?php echo $row['last_name']; ?>"><br><br>

        <label for="date_of_birth">Date of Birth:</label>
        <input type="date" id="date_of_birth" name="date_of_birth" value="<?php echo $row['date_of_birth']; ?>"><br><br>
        <label for="gender">Gender:</label>
        <select id="gender" name="gender">
            <option value="Male" <?php if ($row['gender'] == 'Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if ($row['gender'] == 'Female') echo 'selected'; ?>>Female</option>
        </select><br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo $row['email']; ?>"><br><br>

        <label for="phone_number">Phone Number:</label>
        <input type="text" id="phone_number" name="phone_number" value="<?php echo $row['phone_number']; ?>"><br><br>

        <input type="submit" value="Update Student">
    </form>
    <?php include '../footer.php'; ?>
</body>
</html>