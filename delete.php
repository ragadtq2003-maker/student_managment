
<?php
require_once 'db.php';

$id = (int)($_GET['id'] ?? 0);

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

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Delete student after confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die("Invalid request.");
    }

    $stmt = $pdo->prepare(
        "DELETE FROM students WHERE id = :id"
    );

    $stmt->execute([':id' => $id]);

    setFlash('success', 'Student deleted successfully!');

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student</title>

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
            text-align: center;
        }

        .warning {
            color: #f44336;
            font-size: 22px;
            font-weight: bold;
        }

        .student-info {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        .delete {
            background: #f44336;
            color: white;
        }

        .cancel {
            background: #ce93d8;
            color: #1a1a2e;
        }
    </style>
</head>

<body>

<header>
    <h1>Delete Student</h1>
    <p>Confirm student deletion</p>
</header>

<div class="container">

    <p class="warning">Are you sure?</p>

    <p>Do you want to delete this student?</p>

    <div class="student-info">

        <p>
            <strong>Name:</strong>
            <?= htmlspecialchars($student['name']) ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?= htmlspecialchars($student['email']) ?>
        </p>

        <p>
            <strong>Major:</strong>
            <?= htmlspecialchars($student['major']) ?>
        </p>

    </div>

    <p>This action cannot be undone.</p>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <button type="submit" class="btn delete">
            Yes, Delete
        </button>

        <a href="index.php" class="btn cancel">
            Cancel
        </a>

    </form>

</div>

</body>
</html>
