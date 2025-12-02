<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tuple Pricing Page</title>
    
</head>
<body>
    <?php 
    $greeting = "Lennox";
    $read = true;
    
    if ($read) {
        $message = "You have read $greeting";
    } else {
        $message = "You have not read $greeting";
    }
?>
    <h1>
        <?=$message?>
    </h1>
</body>
</html>