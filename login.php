<?php
    require_once ('config/db.php');
    session_start();
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.84.0">
    <title>System</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/sign-in/">
    <link rel="stylesheet" href="CSS/login.css">


    <!-- Bootstrap core CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- Sweetalert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom styles for this template -->
    <link href="signin.css" rel="stylesheet">
  </head>
  <body class="text-center">

    <?php
        if (isset($_POST['email']) && isset($_POST['password'])){
            $email = stripslashes($_REQUEST['email']);
            $email = mysqli_real_escape_string($conn, $email);
            $password = stripslashes($_REQUEST['password']);
            $password = mysqli_real_escape_string($conn, $password);
            if ($email != '' && $password != ''){
                $sql = "SELECT
                    `user_id`,
                    `user_email`,
                    `user_password`,
                    `user_name`,
                    `user_status`
                FROM
                    `user_account`
                WHERE
                    `user_email` = '$email' AND `user_password` = '".md5($password)."' ";
                $querydata = $conn->query($sql);
                $num = mysqli_num_rows($querydata);
                if ($num>0) {
                    $auth = $querydata->fetch_assoc();
                    $_SESSION['user_login'] = $auth['user_email'];
                    $_SESSION['user_name'] = $auth['user_name'];
                    header("Location: index.php?pt=list_data");
                }else {
                    echo "<script>Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'The system contains no relevant data.'
                    }) </script>";
                }

            } else {
                echo "<script>Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Email or password is wrong!'
                }) </script>";
            }


        }
    
    ?>

    <main class="form-signin">
    <form method="post">
        <img class="mb-4" src="https://upload.wikimedia.org/wikipedia/commons/9/99/Sample_User_Icon.png" alt="" width="100" height="100">
        <h1 class="h3 mb-3 fw-normal">System Students</h1>

        <div class="form-floating">
        <input type="email" class="form-control" name="email" id="floatingInput" placeholder="name@example.com">
        <label for="floatingInput">Email address</label>
        </div>

        <div class="form-floating">
        <input type="password" class="form-control" name="password" id="floatingPassword" placeholder="Password">
        <label for="floatingPassword">Password</label>
        </div>

        <div class="checkbox mb-3">
        <label>
            <input type="checkbox" value="remember-me"> Remember me
        </label>
        </div>

        <button class="w-100 btn btn-lg btn-primary" type="submit">Sign in</button>
        <p class="mt-5 mb-3 text-muted">&copy; 2017–2021</p>
    
    </form>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  </body>
</html>
