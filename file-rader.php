<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <input type="text" name="log" placeholder="Write something...">
        <button type="submit">Wyślij</button>
    </form>
    <?php
    if(isset($_POST['log'])) {
        echo $_POST['log'];
        $chwyt = fopen("log.txt", "a");
        fwrite($chwyt, $_POST['log'] . "\n");
        fclose($chwyt);
    }
   
    ?>
</body>
</html>