<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete STUDENT</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include '../header.php'; ?>
    <h1>Delete STUDENT</h1>
    <?php
    include '../db.php';

    if (isset($_GET['student_id'])) {
        $student_id = $_GET['student_id'];

        $sql = "DELETE FROM students WHERE student_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $student_id);

        if ($stmt->execute()) {
            echo "<p>Student deleted successfully.</p>";
        } else {
            echo "<p>Error deleting student: " . $conn->error . "</p>";
        }

        $stmt->close();
    }

    $conn->close();
    ?>
    <?php include '../footer.php'; ?>
</body>
</html>