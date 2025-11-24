<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin@gmail.com') {
    header('Location: login.php');
    exit;
}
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

    <title>Employee - Home</title>
    <link rel="stylesheet" href="./css/styles.css">
    <link rel="stylesheet" href="./css/home.css">
    <link rel="shortcut icon" href="./images/emp-icon.png" type="image/x-icon">
</head>

<body>

    <!-- Header -->
     <?php
        include_once('./header.php');
     ?>


    <div class="container mt-4" >

        <?php
        include_once('./message.php');
        ?>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Employee's Details
                            <a href="./emp-create.php" class="btn btn-dark float-end">Add Employee</a>
                        </h4>
                    </div>
                    <div class="card-body">

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Location</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php

                                $query = "SELECT * FROM employees WHERE status='active' ORDER BY id DESC ";
                                // echo $query;

                                $res = mysqli_query($connect, $query);

                                if ($res) {

                                    if (mysqli_num_rows($res) > 0) {
                                        $specialId = 1;
                                        while ($row = mysqli_fetch_array($res)) {
                                            // print_r($row);

                                            $sid = $row['id'];
                                            $sname = $row['name'];
                                            $semail = $row['email'];
                                            $sphone = $row['phone'];
                                            $scourse = $row['course'];
                                ?>

                                            <tr>
                                                <td><?= $specialId; ?></td>
                                                <td><?= $sname; ?></td>
                                                <td><?= $semail; ?></td>
                                                <td><?= $sphone; ?></td>
                                                <td><?= $scourse; ?></td>
                                                <td class="d-flex gap-2">
                                                    <a href="./emp-view.php?id=<?= $sid; ?>" class="btn btn-info">View</a>
                                                    <a href="./emp-edit.php?id=<?= $sid; ?>" class="btn btn-warning">Edit</a>
                                                    <form action="./query.php" method="POST">
                                                        <input type="hidden" name="id" value="<?= $sid; ?>">
                                                        <input type="submit" value="Delete" name="delete_student" class="btn btn-danger">
                                                    </form>
                                                </td>
                                            </tr>


                                        <?php
                                            $specialId++;
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="6" class="text-danger fw-bold py-5 text-center">
                                                Data Not Found !!!
                                            </td>
                                        </tr>
                                <?php
                                    }
                                }


                                ?>




                            </tbody>
                        </table>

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