
<?php
require_once 'db.php';

$id = (int)($_GET['id'] ?? 0);
$error = "";

// Get student information
$stmt = $pdo->prepare(
    "SELECT * FROM students WHERE id = :id"
);

$stmt->execute([':id' => $id]);
$student = $stmt->fetch();

if (!$student) {
    setFlash('error', 'Student not found.');
    header("Location: index.php");
    exit;
}

$name = $student['name'];
$email = $student['email'];
$major = $student['major'];

// Update student
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $major = trim($_POST['major'] ?? '');

    // Validation
    if ($name === '' || $email === '' || $major === '') {
        $error = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email.";

    } elseif (strlen($name) > 100 || strlen($email) > 150 || strlen($major) > 100) {
        $error = "Input is too long.";

    } else {
        try {
            $stmt = $pdo->prepare(
                "UPDATE students
                 SET name = :name,
                     email = :email,
                     major = :major
                 WHERE id = :id"
            );

            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':major' => $major,
                ':id' => $id
            ]);

            setFlash('success', 'Student updated successfully!');

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
            $error = $e->getCode() === '23000'
                ? "This email already exists."
                : "Unable to update student.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #0f0f1a;
            color: #e0e0e0;
            font-family: 'Inter', Arial, sans-serif;
            margin: 0;
        }

        header {
            background: linear-gradient(135deg, #1a1a2e, #2d1b3d);
            padding: 30px;
            text-align: center;
        }

        h1 {
            color: #ce93d8;
            margin: 0;
        }

        .container {
            width: 90%;
            max-width: 550px;
            margin: 40px auto;
            background: #1a1a2e;
            padding: 30px;
            border-radius: 12px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #ce93d8;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: #e0e0e0;
            border-radius: 6px;
        }

        input:focus {
            outline: none;
            border-color: #ce93d8;
        }

        .btn {
            display: inline-block;
            background: #ce93d8;
            color: #1a1a2e;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        .cancel {
            background: #353545;
            color: white;
        }

        .error {
            background: #f44336;
            color: white;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<header>
    <h1>Edit Student</h1>
    <p>Update student information</p>
</header>

<div class="container">

    <?php if ($error): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label for="name">Student Name</label>
        <input type="text" id="name" name="name"
               value="<?= htmlspecialchars($name) ?>"
               maxlength="100" required>

        <label for="email">Email Address</label>
        <input type="email" id="email" name="email"
               value="<?= htmlspecialchars($email) ?>"
               maxlength="150" required>

        <label for="major">Major</label>
        <input type="text" id="major" name="major"
               value="<?= htmlspecialchars($major) ?>"
               maxlength="100" required>

        <button type="submit" class="btn">
            Update Student
        </button>

        <a href="index.php" class="btn cancel">
            Cancel
        </a>

    </form>

</div>

</body>
</html>
