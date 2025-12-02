<?php 

$books = [
    [
        'name' => 'Our Dreams',
        'author' => 'Lennox.L',
        'releaseYear' => '2006',
        'PurchaseUrl' => 'http://example.com'
    ],
    [
        'name' => 'Our Dreams',
        'author' => 'Lennox.L',
        'PurchaseUrl' => 'http://example.com'
    ]
];

function filterByAuthor($books, $author) {
    $filteredBooks = [];
    // Function receives the data in the parenthesis
    foreach ($books as $book) {
        if ($book['author'] === $author) {
            $filteredBooks[] = $book;
        }
    }
    
    return $filteredBooks;
}

// Call the function with proper arguments
$filteredBooks = filterByAuthor($books, 'Lennox.L');

// Display the results
foreach ($filteredBooks as $book) {
    echo $book['name'] . " by " . $book['author'];
    if (isset($book['releaseYear'])) {
        echo " (" . $book['releaseYear'] . ")";
    }
    echo "\n";
}

// Include/require statement (fix filename if needed)
// require "functionrealview.php";

?>