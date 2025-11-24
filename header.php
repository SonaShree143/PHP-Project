<?php

if(isset($_POST['logout']))
{
        header('Location:./login.php');
        session_destroy();
}

?>

<header>
    <h2>Empapp</h2>
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
            <input type="submit" value="Logout" class="logout" name="logout">
    </form>
</header>