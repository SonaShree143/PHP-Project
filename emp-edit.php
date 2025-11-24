<?php
include_once('./config/dbcon.php');
?>

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="./css/styles.css">
    <link rel="shortcut icon" href="./images/emp-icon.png" type="image/x-icon">

    <title>Employee - Edit </title>
</head>

<body>


    <!-- Header -->
    <?php
    include_once('./header.php');
    ?>

    <div class="container mt-5">


        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Employee Edit
                            <a href="index.php" class="btn btn-danger float-end">BACK</a>
                        </h4>
                    </div>
                    <div class="card-body">

                        <?php


                        if (isset($_GET['id'])) {
                            $id = $_GET['id'];
                            // echo $id;


                            $query = "SELECT * FROM employees where id='$id'";
                            // echo $query;

                            $res = mysqli_query($connect, $query);

                            if ($res) {
                                $row = mysqli_fetch_array($res);

                                $sid = $row['id'];
                                $sname = $row['name'];
                                $semail = $row['email'];
                                $sphone = $row['phone'];
                                $scourse = $row['course'];
                            }
                        }


                        ?>




                        <form action="./query.php" method="POST">

                            <input type="hidden" name="id" value="<?= $sid; ?>">

                            <div class="mb-3">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" value="<?= $sname; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" value="<?= $semail; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control" value="<?= $sphone; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Location</label>
                                <input type="text" name="course" class="form-control" value="<?= $scourse; ?>" required>
                            </div>
                            <div class="mb-3">
                                <button type="submit" name="update_student" class="btn btn-primary">
                                    Save
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php
    include_once('./footer.php');
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>