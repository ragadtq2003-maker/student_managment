
<?php
require_once 'db.php';

// Pagination
$limit = 10;
$page = max(1, (int)($_GET['page'] ?? 1));

$total = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalPages = max(1, ceil($total / $limit));

$page = min($page, $totalPages);
$offset = ($page - 1) * $limit;

// Get students
$stmt = $pdo->prepare(
    "SELECT * FROM students
     ORDER BY id ASC
     LIMIT :limit OFFSET :offset"
);

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$students = $stmt->fetchAll();
$flash = getFlash();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>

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
            max-width: 1200px;
            margin: 30px auto;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            background: #ce93d8;
            color: #1a1a2e;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .btn:hover {
            opacity: 0.8;
        }

        .delete {
            background: #f44336;
            color: white;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #1a1a2e;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        th {
            color: #ce93d8;
            background: #2d1b3d;
        }

        tr:hover {
            background: rgba(255,255,255,0.05);
        }

        .pagination {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 25px;
        }

        .pagination a {
            padding: 10px 15px;
            background: #1a1a2e;
            color: #e0e0e0;
            text-decoration: none;
            border-radius: 5px;
        }

        .pagination a.active {
            background: #ce93d8;
            color: #1a1a2e;
        }

        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .success {
            background: #4caf50;
            color: white;
        }

        .error {
            background: #f44336;
            color: white;
        }
    </style>
</head>

<body>

<header>
    <h1>Student Management System</h1>
    <p>Manage student records easily</p>
</header>

<div class="container">

    <?php if ($flash): ?>
        <div class="alert <?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php endif; ?>

    <div class="actions">
        <a href="add.php" class="btn">+ Add Student</a>
        <a href="search.php" class="btn">Search Students</a>
    </div>

    <h2>Students List</h2>
    <p>Total Students: <?= $total ?></p>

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
                        <td><?= $student['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($student['name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($student['email']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($student['major']) ?>
                        </td>

                        <td>
                            <a class="btn"
                               href="edit.php?id=<?= $student['id'] ?>">
                                Edit
                            </a>

                            <a class="btn delete"
                               href="delete.php?id=<?= $student['id'] ?>">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($students)): ?>
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?= $i ?>"
               class="<?= $i == $page ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>

</div>

</body>
</html>
