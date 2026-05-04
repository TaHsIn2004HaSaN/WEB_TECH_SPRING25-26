<?php
include 'db.php';
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Edit Student</h3>

    <form method="POST" class="card p-4 shadow">
        <input type="text" name="name" value="<?php echo $row['name']; ?>" class="form-control mb-3">
        <input type="email" name="email" value="<?php echo $row['email']; ?>" class="form-control mb-3">
        <input type="text" name="dept" value="<?php echo $row['department']; ?>" class="form-control mb-3">

        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>

    <?php
    if (isset($_POST['update'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $dept = $_POST['dept'];

        $query = "UPDATE students 
                  SET name='$name', email='$email', department='$dept'
                  WHERE id=$id";

        if (mysqli_query($conn, $query)) {
            echo "<div class='alert alert-success mt-3'>Updated Successfully!</div>";
        }
    }
    ?>
</div>

</body>
</html>