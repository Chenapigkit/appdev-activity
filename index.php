<?php
include('db.php'); // uses $pdo

// 🔥 DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: index.php");
    exit();
}

// 🔥 SELECT DATA
$stmt = $pdo->prepare("SELECT * FROM students");
$stmt->execute();
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>

    <style>
        body {
            font-family: Arial;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            margin: 0;
        }

        .container {
            width: 70%;
            margin: 50px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        h1 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #4facfe;
            color: white;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        .delete-btn {
            background: red;
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        .delete-btn:hover {
            background: darkred;
        }

        .edit-btn {
            background: #ffc107;
            color: black;
            border: none;
            padding: 6px 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        .edit-btn:hover {
            background: #e0a800;
        }

        .search-box {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 70%;
            margin: 30px auto 0;
        }
    </style>
</head>

<body>

<!-- 🔥 TOP BAR -->
<div class="top-bar">
    <h1>Student Records</h1>

    <div>
        <a href="create.php">
            <button style="
                background: #28a745;
                color: white;
                border: none;
                padding: 8px 14px;
                border-radius: 6px;
                cursor: pointer;
                margin-right: 10px;
            ">
                + Add Student
            </button>
        </a>

        <input type="text" class="search-box" onkeyup="searchTable(this)" placeholder="Search...">
    </div>
</div>

<!-- 🔥 TABLE -->
<div class="container">

    <table id="studentTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php if (count($students) > 0): ?>
                <?php foreach ($students as $row): ?>
                    <tr>
                        <td><?= $row['id']; ?></td>
                        <td><?= $row['name']; ?></td>
                        <td><?= $row['email']; ?></td>
                        <td><?= $row['course']; ?></td>
                        <td>

                            <!-- ✏️ EDIT BUTTON -->
                            <a href="edit.php?id=<?= $row['id']; ?>">
                                <button class="edit-btn">Edit</button>
                            </a>

                            <!-- 🗑 DELETE BUTTON -->
                            <a href="?delete=<?= $row['id']; ?>"
                               onclick="return confirm('Delete this record?')">
                                <button class="delete-btn">Delete</button>
                            </a>

                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No records found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

<script>
function searchTable(input) {
    let filter = input.value.toLowerCase();
    let rows = document.querySelectorAll("#studentTable tbody tr");

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(filter) ? "" : "none";
    });
}
</script>

</body>
</html>