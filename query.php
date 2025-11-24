<?php
session_start();
include_once('./config/dbcon.php');

if (isset($_POST['save_student'])) {
    // echo 'Working';

    $sname = $_POST['name'];
    $semail = $_POST['email'];
    $sphone = $_POST['phone'];
    $scourse = $_POST['course'];
    $sstatus = 'active';

    $query = "INSERT INTO employees (name,email,phone,course,status) VALUES ('$sname','$semail','$sphone','$scourse','$sstatus')";

    // echo $query;
    $res = mysqli_query($connect, $query);

    if ($res) {
        $_SESSION['message'] = "Data Inserted Successfully";
        $_SESSION['alert'] = "Data Inserted Successfully";
        header('Location:./index.php');
    } else {
        $_SESSION['message'] = "Data Not Inserted Successfully";
        $_SESSION['alert'] = "Data Not Inserted Successfully";
        header('Location:./index.php');
    }
}


if (isset($_POST['update_student'])) {

    $sid = $_POST['id'];
    $sname = $_POST['name'];
    $semail = $_POST['email'];
    $sphone = $_POST['phone'];
    $scourse = $_POST['course'];
    $sstatus = 'active';

    $query = "UPDATE employees SET name='$sname',email='$semail',phone='$sphone',course='$scourse',status='$sstatus' WHERE id='$sid'";

    // echo $query;
    $res = mysqli_query($connect, $query);

    if ($res) {
        $_SESSION['message'] = "Data Updated Successfully";
        $_SESSION['alert'] = "Data Updated Successfully";
        header('Location:./index.php');
    } else {
        $_SESSION['message'] = "Data Not Updated Successfully";
        $_SESSION['alert'] = "Data Not Updated Successfully";
        header('Location:./index.php');
    }
}


if (isset($_POST['delete_student'])) {
    $sid = $_POST['id'];
    $sstatus = "inactive";

    $query = "UPDATE employees SET status='$sstatus' WHERE id='$sid'";

    $res = mysqli_query($connect, $query);

    if ($res) {
        $_SESSION['message'] = "Data Deleted Successfully";
        $_SESSION['alert'] = "Data Deleted Successfully";
        header('Location:./index.php');
        exit();
    } else {
        $_SESSION['message'] = "Data Not Deleted Successfully";
        $_SESSION['alert'] = "Data Not Deleted Successfully";
        header('Location:./index.php');
        exit();
    }
}
