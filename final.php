<?php
$conn = new mysqli("localhost", "root", "", "college");
if ($conn->connect_error) { die("Connection Failed"); }

// CREATE
if (isset($_POST['submit'])) {
    $name  = $_POST['name'];
    $age   = $_POST['age'];
    $email = $_POST['email'];

    $conn->query("INSERT INTO student(name, age, email)
                  VALUES('$name', '$age', '$email')");

    header("Location: practice.php");
    exit;
}

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM student WHERE id=$id");
    header("Location: practice.php");
    exit;
}
?>

<html>
<body>

<h2>Add Student</h2>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Age: <input type="number" name="age" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    <button name="submit">Save</button>
</form>

<hr>

<h2>Student List</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th><th>Name</th><th>Age</th><th>Email</th><th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM student");
while ($row = $result->fetch_assoc()) {
    echo "
    <tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['age']}</td>
        <td>{$row['email']}</td>
        <td>
            <a href='edit.php?id={$row['id']}'>Edit</a> |
            <a href='practice.php?delete={$row['id']}'
               onclick=\"return confirm('Delete?');\">Delete</a>
        </td>
    </tr>";
}
?>
</table>

</body>
</html>

<?php
/*$conn = new mysqli("localhost", "root", "", "college");
if ($conn->connect_error) { die("Connection Failed"); }

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM student WHERE id=$id");
$data = $result->fetch_assoc();

// UPDATE when submitted
if (isset($_POST['update'])) {
    $name  = $_POST['name'];
    $age   = $_POST['age'];
    $email = $_POST['email'];

    $conn->query("UPDATE student 
                  SET name='$name', age='$age', email='$email' 
                  WHERE id=$id");

    header("Location: practice.php");
    exit;
}
?>

<html>
<body>

<h2>Edit Student</h2>

<form method="POST">
    Name: <input type="text" name="name" value="<?php echo $data['name']; ?>" required><br><br>
    Age: <input type="number" name="age" value="<?php echo $data['age']; ?>" required><br><br>
    Email: <input type="email" name="email" value="<?php echo $data['email']; ?>" required><br><br>

    <button name="update">Update</button>
</form>

</body>
</html>

*/