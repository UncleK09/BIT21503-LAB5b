<?php
require "db.php";

$originalMatric = trim($_POST["original_matric"] ?? $_GET["matric"] ?? "");

if ($originalMatric === "" || strlen($originalMatric) > 10) {
    http_response_code(400);
    exit("Invalid matric number.");
}

$stmt = $conn->prepare(
    "SELECT matric, name, programme FROM students WHERE matric = ?"
);
$stmt->bind_param("s", $originalMatric);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    http_response_code(404);
    exit("Student not found.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = trim($_POST["matric"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $programme = trim($_POST["programme"] ?? "");

    if ($matric === "" || $name === "" || $programme === "") {
        $error = "Please fill in all fields.";
        $student = compact("matric", "name", "programme");
    } elseif (strlen($matric) > 10 || strlen($name) > 100 || strlen($programme) > 30) {
        $error = "Matric must be at most 10 characters, name 100, and programme 30.";
        $student = compact("matric", "name", "programme");
    } else {
        try {
            $stmt = $conn->prepare(
                "UPDATE students
                 SET matric = ?, name = ?, programme = ?
                 WHERE matric = ?"
            );
            $stmt->bind_param("ssss", $matric, $name, $programme, $originalMatric);
            $stmt->execute();
            $stmt->close();

            header("Location: index.php");
            exit;
        } catch (mysqli_sql_exception $e) {
            $error = ($e->getCode() === 1062)
                ? "That matric number already exists."
                : "Could not update the student.";

            $student = compact("matric", "name", "programme");
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit student</title>
</head>
<body>
    <h1>Edit student</h1>

    <?php if ($error !== ""): ?>
        <p style="color:red"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="original_matric"
               value="<?= htmlspecialchars($originalMatric) ?>">

        <p>
            Matric:
            <input name="matric" maxlength="10" required
                   value="<?= htmlspecialchars($student["matric"]) ?>">
        </p>
        <p>
            Name:
            <input name="name" maxlength="100" required
                   value="<?= htmlspecialchars($student["name"]) ?>">
        </p>
        <p>
            Programme:
            <input name="programme" maxlength="30" required
                   value="<?= htmlspecialchars($student["programme"]) ?>">
        </p>

        <button type="submit">Update student</button>
    </form>

    <p><a href="index.php">Back to student list</a></p>
</body>
</html>