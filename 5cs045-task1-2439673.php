<?php
$host     = "mi-linux.wlv.ac.uk";
$dbname   = "db2439673";
$username = "db2439673";
$password = "Dontforget901";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("<p style='color:red;'>Connection failed: " . $conn->connect_error . "</p>");
}

$sql    = "SELECT Book_name, Genre, Price, Date_of_release FROM books ORDER BY Book_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>5CS045 – Task 1 – Book List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
            background-color: #f5f5f5;
        }
        h1 {
            color: #333;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        th {
            background-color: #4a90d9;
            color: white;
            padding: 12px 15px;
            text-align: left;
        }
        td {
            padding: 10px 15px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #eef4fb;
        }
        p.info {
            color: #666;
            font-size: 0.9em;
        }
    </style>
</head>
<body>

    <h1>Book Catalogue</h1>
    <p class="info">5CS045 – Web Development – Task 1 | Student ID: 2439673</p>

    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Book Name</th>
                    <th>Genre</th>
                    <th>Price</th>
                    <th>Date of Release</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['Book_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['Genre']); ?></td>
                        <td>£<?php echo number_format($row['Price'], 2); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['Date_of_release'])); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="color:red;">No books found in the database.</p>
    <?php endif; ?>

</body>
</html>

<?php
$conn->close();
?>
