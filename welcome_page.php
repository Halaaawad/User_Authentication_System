<?php    
         session_start();
         $name=$_SESSION['name'];    
         echo'Welcome: '. $name.'<br>';
?>

<html>
<head>
    <title>CHATAPP ENTRY</title>
    <style> 
        body {
            font-family: Arial, sans-serif;
            background-image: url('background.jpg');
            background-size: cover;      /* makes the image cover the entire page */
            background-repeat: no-repeat; /* prevents tiling */
            background-position: center; 
            color: #7a0943ff;
            text-align: center;
            padding-top: 50px;
            font-size: 50px
        }
    </style>    
</head>