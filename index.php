<?php
    require("config/db.php");
    session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project PHP</title>

    <!-- Jquery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- sweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link rel="stylesheet" href="CSS/font.css">

</head>
<body>
    
<?php 
    require("components/Navbar.php");
    require("config/db.php");
    
    if (isset($_SESSION['user_email']) || !isset($_SESSION['user_name'])){
        header("Location: login.php");
    }

?>

<div class="container">
  <?php 
    if (isset($_GET['pt'])) {
        $page = $_GET['pt'];
        if ($page == "insert_data"){
            require("components/insert_data.php");
        } elseif ($page == "list_data"){
            require("components/list_data.php");
        } else {
            require("components/list_data.php");
        }
    } 
  
  ?>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>