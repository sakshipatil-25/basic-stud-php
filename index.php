<?php
// ---------- DATABASE CONNECTION ----------
$host = "localhost";
$user = "root";
$password = "";
$dbname = "student_system";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ---------- INSERT ----------
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $subject = $_POST['subject'];
    $marks = $_POST['marks'];
    $conn->query("INSERT INTO students (name, subject, marks) VALUES ('$name', '$subject', '$marks')");
    header("Location: index.php");
}

// ---------- DELETE ----------
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM students WHERE id=$id");
    header("Location: index.php");
}

// ---------- UPDATE ----------
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $subject = $_POST['subject'];
    $marks = $_POST['marks'];
    $conn->query("UPDATE students SET name='$name', subject='$subject', marks='$marks' WHERE id=$id");
    header("Location: index.php");
}

// ---------- FETCH FOR EDIT ----------
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM students WHERE id=$id");
    $editData = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Marks System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        form {
            max-width: 400px;
            margin: auto;
            padding: 15px;
            background: white;
            box-shadow: 0 0 10px #ccc;
            border-radius: 10px;
        }

        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button {
            padding: 10px 15px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #218838;
        }

        table {
            width: 80%;
            margin: 30px auto;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #007bff;
            color: white;
        }

        a {
            text-decoration: none;
            margin: 0 5px;
            color: #007bff;
        }

        a:hover {
            text-decoration: underline;
        }

        .delete {
            color: red;
        }
    </style>
</head>
<body>

<h2>Student Marks Management</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
    <input type="text" name="name" placeholder="Enter Name" value="<?= $editData['name'] ?? '' ?>" required>
    <input type="text" name="subject" placeholder="Enter Subject" value="<?= $editData['subject'] ?? '' ?>" required>
    <input type="number" name="marks" placeholder="Enter Marks" value="<?= $editData['marks'] ?? '' ?>" required>

    <?php if ($editData): ?>
        <button type="submit" name="update">Update</button>
    <?php else: ?>
        <button type="submit" name="add">Add</button>
    <?php endif; ?>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Subject</th>
        <th>Marks</th>
        <th>Actions</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM students");
    while ($row = $result->fetch_assoc()):
    ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['subject']) ?></td>
        <td><?= $row['marks'] ?></td>
        <td>
            <a href="?edit=<?= $row['id'] ?>">Edit</a>
            <a href="?delete=<?= $row['id'] ?>" class="delete" onclick="return confirm('Are you sure to delete?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
