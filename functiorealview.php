<!DOCTYPE html>
<!-- Arrows are for association and could be like dictionaries key value pairs -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books Pricing Page</title>
</head>
<body>
    <h1>Recommended Books</h1>
    
    <?php 
    // Define the books array
    $books = [
        [
            'name' => 'Our Dreams',
            'author' => 'Lennox.L',
            'releaseYear' => '2006',
            'PurchaseUrl' => 'http://example.com'
        ],
        [
            'name' => 'Another Dream',
            'author' => 'Lennox.L',
            'PurchaseUrl' => 'http://example.com'
        ],
        [
            'name' => 'Different Book',
            'author' => 'Other Author',
            'releaseYear' => '2010',
            'PurchaseUrl' => 'http://example.com'
        ]
    ];

    // Define the filter function
    function filterByAuthor($books, $author) {
        $filteredBooks = [];
        foreach ($books as $book) {
            if ($book['author'] === $author) {
                $filteredBooks[] = $book;
            }
        }
        return $filteredBooks;
    }
    ?>
    
    <ul>
        <!-- Looping over the filtered list -->
        <?php foreach(filterByAuthor($books, 'Lennox.L') as $book) : ?>
            <li>
                <a href="<?= $book['PurchaseUrl'] ?>">
                    <?= $book['name']; ?>
                    <?php if (isset($book['releaseYear'])) : ?>
                        (<?= $book['releaseYear']; ?>)
                    <?php endif; ?>
                    - By <?= $book['author']; ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <p>
        Total books by Lennox.L: <?= count(filterByAuthor($books, 'Lennox.L')); ?>
    </p>
</body>
</html>
<!-- An array is a programming equivalent of a folder -->