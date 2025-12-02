<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tuple Pricing Page</title>
    
</head>
<body>
    <h1> Recommended Books </h1>
    <?php 
    $books=["Hello world",
        "Hello world",
        "Hello world"
    ];
    ?>
   <ul>//looping over the list
       <?php foreach($books as $book){
        echo"<li>".$book."</li>"
       }
       ?>
   </ul>
</body>
</html>//an array ias a programming equivalent of a folder
$book = [""]//array  for each books as book