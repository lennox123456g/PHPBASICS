<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tuple Pricing Page</title>
</head>
<body>
    <h1>Recommended Books</h1>
    <?php 
    $books = [
        [
            'name' => 'Our Dreams',
            'author' => 'Lennox.L',
            'releaseYear' => '2006',
            'PurchaseUrl' => 'http://example.com'
        ],
        [
            'name' => 'Another Book',
            'author' => 'Lennox.L',
            'releaseYear' => '2008',
            'PurchaseUrl' => 'http://example.com'
        ]
    ];
    ?>
    
    <ul>
        <!-- Looping over the list -->
        <?php foreach($books as $book) : ?>
            <?php if ($book['author'] == 'Lennox.L') : ?>
                <li>
                    <a href="<?= $book['PurchaseUrl'] ?>">
                        <?= $book['name']; ?> (<?= $book['releaseYear']; ?>) - By <?= $book['author']; ?>
                    </a>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>
</body>
</html>