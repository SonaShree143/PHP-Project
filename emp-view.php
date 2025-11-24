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

    <title>Employee - View</title>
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
                        <h4>Employee Details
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

                                $sname = $row['name'];
                                $semail = $row['email'];
                                $sphone = $row['phone'];
                                $scourse = $row['course'];
                            }
                        }


                        ?>



                        <div class="mb-3">
                            <label class="mb-2">Name</label>
                            <p class="form-control">
                                <?= $sname; ?>
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="mb-2">Email</label>
                            <p class="form-control">
                                <?= $semail; ?>

                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="mb-2">Phone</label>
                            <p class="form-control">
                                <?= $sphone; ?>

                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="mb-2">Location</label>
                            <p class="form-control">
                                <?= $scourse; ?>

                            </p>
                        </div>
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