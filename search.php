
<?php
require_once 'db.php';

$search = trim($_GET['search'] ?? '');
$students = [];

// Search for students
if ($search !== '') {

    $stmt = $pdo->prepare(
        "SELECT * FROM students
         WHERE name LIKE :name
         OR email LIKE :email
         OR major LIKE :major
         ORDER BY id ASC"
    );

    $stmt->execute([
        ':name' => "%$search%",
        ':email' => "%$search%",
        ':major' => "%$search%"
    ]);

    $students = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Students</title>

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
            max-width: 1100px;
            margin: 40px auto;
            background: #1a1a2e;
            padding: 25px;
            border-radius: 12px;
        }

        form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 25px;
        }

        input {
            flex: 1;
            min-width: 200px;
            padding: 12px;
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
            padding: 12px 18px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        .back {
            background: #353545;
            color: white;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        th {
            color: #ce93d8;
            background: #2d1b3d;
        }

        tr:hover {
            background: rgba(255,255,255,0.04);
        }

        .edit {
            color: #ce93d8;
            text-decoration: none;
            margin-right: 10px;
        }

        .delete {
            color: #f44336;
            text-decoration: none;
        }

        .results {
            color: #4caf50;
        }
    </style>
</head>

<body>

<header>
    <h1>Search Students</h1>
    <p>Search by name, email or major</p>
</header>

<div class="container">

    <form method="GET">

        <input type="text" name="search"
               placeholder="Enter name, email or major"
               value="<?= htmlspecialchars($search) ?>"
               required>

        <button type="submit" class="btn">
            Search
        </button>

        <a href="index.php" class="btn back">
            Back
        </a>

    </form>

    <?php if ($search !== ''): ?>

        <p class="results">
            Results found: <?= count($students) ?>
        </p>

        <?php if (count($students) > 0): ?>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Major</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($students as $student): ?>

                            <tr>
                                <td><?= (int)$student['id'] ?></td>

                                <td><?= htmlspecialchars($student['name']) ?></td>

                                <td><?= htmlspecialchars($student['email']) ?></td>

                                <td><?= htmlspecialchars($student['major']) ?></td>

                                <td>
                                    <a class="edit"
                                       href="edit.php?id=<?= (int)$student['id'] ?>">
                                        Edit
                                    </a>

                                    <a class="delete"
                                       href="delete.php?id=<?= (int)$student['id'] ?>">
                                        Delete
                                    </a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <p>No students found.</p>

        <?php endif; ?>

    <?php endif; ?>

</div>

</body>
</html>
