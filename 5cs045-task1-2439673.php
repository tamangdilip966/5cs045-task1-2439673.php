```php
<?php
// Database connection details
$host     = "localhost";
$dbname   = "db2439673";
$username = "2439673";
$password = ""; // leave empty for uni server

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("<p style='color:red;'>Connection failed: " . $conn->connect_error . "</p>");
}

// SQL query
$sql = "SELECT Book_name, Genre, Price, Date_of_release FROM books ORDER BY Book_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Catalogue</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        th {
            background-color: #007BFF;
            color: white;
            padding: 10px;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #eef;
        }
    </style>
</head>
<body>

<h1>Book Catalogue</h1>

<?php if ($result && $result->num_rows > 0): ?>
    <table>
        <tr>
            <th>Book Name</th>
            <th>Genre</th>
            <th>Price (£)</th>
            <th>Date of Release</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['Book_name']); ?></td>
                <td><?php echo htmlspecialchars($row['Genre']); ?></td>
                <td><?php echo number_format($row['Price'], 2); ?></td>
                <td><?php echo date('d/m/Y', strtotime($row['Date_of_release'])); ?></td>
            </tr>
        <?php endwhile; ?>

    </table>
<?php else: ?>
    <p style="color:red; text-align:center;">No books found.</p>
<?php endif; ?>

</body>
</html>

<?php
$conn->close();
?>
```
