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

    if (empty($_GET['student_id'])) {
        header('Location: ../index.php');
        exit;
    }

    $student_id = $_GET['student_id'];

    $sql = "DELETE FROM students WHERE student_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $student_id);

    if ($stmt->execute()) {
        header('Location: ../index.php');
        exit;
    } else {
        echo "<p>Error deleting student: " . $conn->error . "</p>";
    }

    $stmt->close();
    ?>
    <?php include '../footer.php'; ?>
</body>
</html>