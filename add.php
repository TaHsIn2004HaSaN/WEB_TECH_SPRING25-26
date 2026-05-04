<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3 class="mb-4">Add New Student</h3>

    <form method="POST" class="card p-4 shadow">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Registration No</label>
            <input type="text" name="reg" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Department</label>
            <input type="text" name="dept" class="form-control" required>
        </div>

        <button type="submit" name="submit" class="btn btn-success">Add Student</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $reg = $_POST['reg'];
        $dept = $_POST['dept'];

        $query = "INSERT INTO students(name,email,registration_no,department)
                  VALUES('$name','$email','$reg','$dept')";

        if (mysqli_query($conn, $query)) {
            echo "<div class='alert alert-success mt-3'>Student Added Successfully!</div>";
        }
    }
    ?>
</div>

</body>
</html>