<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="wstudent_idth=device-wstudent_idth, initial-scale=1.0">
    <title>Advanced IT student list</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <h1>Advanced IT student list</h1>
    <?php
    include 'db.php';

    $sql = "SELECT * FROM students";
    $result = $conn->query($sql);

    foreach ($result as $row) {
        echo "<div class='student-card'>
                <table>
                    <head>
                        <tr>
                            <th>Student ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Date of Birth</th>
                            <th>Gender</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>Actions</th>
                        </tr>
                    </head>
                    <tbody>
                        <tr>
                            <td>" . $row['student_id'] . "</td>
                            <td>" . $row['first_name'] . "</td>
                            <td>" . $row['last_name'] . "</td>
                            <td>" . $row['date_of_birth'] . "</td>
                            <td>" . $row['gender'] . "</td>
                            <td>" . $row['email'] . "</td>
                            <td>" . $row['phone_number'] . "</td>
                            <td>
                                <a href='crud/update.php?student_id=" . $row['student_id'] . "'>Update</a> |
                                <a href='crud/delete.php?student_id=" . $row['student_id'] . "'>Delete</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
              </div>";
    }
    $conn->close();
    ?>
    <?php include 'footer.php'; ?>
</body>
</html>