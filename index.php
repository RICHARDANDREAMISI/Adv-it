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
    <div class='student-card'>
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
                    <body>
                        <?php
                        include 'db.php';

                        $sql = "SELECT * FROM students";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $row['student_id'] . "</td>";
                                echo "<td>" . $row['first_name'] . "</td>";
                                echo "<td>" . $row['last_name'] . "</td>";
                                echo "<td>" . $row['date_of_birth'] . "</td>";
                                echo "<td>" . $row['gender'] . "</td>";
                                echo "<td>" . $row['email'] . "</td>";
                                echo "<td>" . $row['phone_number'] . "</td>";
                                echo "<td>
                                        <a href='crud/update.php?student_id=" . $row['student_id'] . "'><button>Update</button></a> |
                                        <a href='crud/delete.php?student_id=" . $row['student_id'] . "'><button>Delete</button></a>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8'>No students found.</td></tr>";
                        }
                        $conn->close();
    ?>
                    </body>
                </table>
            </div>
            <?php include 'footer.php'; ?>
</body>
</html>