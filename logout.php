<?php
    session_start();
    if(empty($_SESSION['id']));
        header('Location:login.php');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div style="width: 150px;margin:auto;height: 500%;margin-top: 300px;"></div>

    <?php
        include 'connect.php';
        session_destroy();

        echo'<meta http-equiv="refresh" content="2,url=login.php">';
        echo '<progress max=100><strong>progress:60% done.</strong></progress><br>';
        echo'<span class="itext">Logging out please wait!....</span>';
        
        
    ?>
</body>
</html>