<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include '../db.php';
    function validates($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    // $first_name = validates($_POST['first_name']);
    // $last_name = validates($_POST['last_name']);
    // $date_of_birth = validates($_POST['date_of_birth']);
    // $gender = validates($_POST['gender']);
    // $email = validates($_POST['email']);
    // $phone_number = validates($_POST['phone_number']);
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
        $sql = "INSERT INTO students (first_name, last_name, date_of_birth, gender, email, phone_number) VALUES ('$first_name', '$last_name', '$date_of_birth', '$gender', '$email', '$phone_number')";
        if ($conn->query($sql) === TRUE) {
            header('Location: ../index.php');
            exit;
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADD STUDENT</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include '../header.php'; ?>
    <h1>ADD STUDENT</h1>

    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <label for="first_name">First Name:</label>
        <input type="text" id="first_name" name="first_name"> <?php echo $first_name_error ?? ''; ?><br><br>

        <label for="last_name">Last Name:</label>
        <input type="text" id="last_name" name="last_name"> <?php echo $last_name_error ?? ''; ?><br><br>

        <label for="date_of_birth">Date of Birth:</label>
        <input type="date" id="date_of_birth" name="date_of_birth"> <?php echo $date_of_birth_error ?? ''; ?><br><br>

        <label for="gender">Gender:</label> 
        <select id="gender" name="gender">
            <option value="Male">Male</option>  
            <option value="Female">Female</option>  
            <option value="Other">Other</option>    
        </select> <?php echo $gender_error ?? ''; ?><br><br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email"> <?php echo $email_error ?? ''; ?><br><br>   
        <label for="phone_number">Phone Number:</label>
        <input type="text" id="phone_number" name="phone_number"> <?php echo $phone_number_error ?? ''; ?><br><br>   
        <input type="submit" value="Add Student">     
    </form>
    <?php include '../footer.php'; ?>
</body>
</html>