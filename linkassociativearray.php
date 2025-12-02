<!DOCTYPE html>..arrows are for association and could be like dictionaries key value pairs
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tuple Pricing Page</title>
    
</head>
<body>
    <h1> Recommended Books </h1>
    <?php 
    $books=[['name' => 'Our Dreams',
    'author' => 'Lennox.L',
    'PurchaseUrl' => 'http://example.com'],

    ['name' => 'Our Dreams',
    'author' => 'Lennox.L',
    'PurchaseUrl' => 'http://example.com']
    ];

    ?>
   <ul>//looping over the list
       <?php foreach($books as $book) :?>
        <li>
            <a href="<?=$book['PurchaseUrl']?>">
            <?= $book['name']; ?>
            </a>
        </li>
        <?php endforeach; ?>
   </ul>
</body>
</html>//an array ias a programming equivalent of a folder