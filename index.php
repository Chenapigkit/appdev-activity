<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>

    <!-- 🔥 Simple Modern UI -->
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
            margin-bottom: 20px;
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

        tr:hover {
            background: #e6f7ff;
        }

        .delete-btn {
            background: #ff4d4d;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        .delete-btn:hover {
            background: #cc0000;
        }

        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .search-box {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
    </style>

</head>
<body>

<div class="container">

    <div class="header-bar">
        <h1>Student Records</h1>
        <input type="text" class="search-box" placeholder="Search..." onkeyup="searchTable(this)">
    </div>

    <table id="studentTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['name']; ?></td>
                <td>
                    <a href="?delete=<?= $row['id']; ?>"
                       onclick="return confirm('Delete this record?')">
                        <button class="delete-btn">Delete</button>
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</div>

<!-- 🔍 Search Function -->
<script>
function searchTable(input) {
    let filter = input.value.toLowerCase();
    let rows = document.querySelectorAll("#studentTable tbody tr");

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
}
</script>

</body>
</html>