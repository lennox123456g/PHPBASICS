<?php
// Define the books array with proper formatting
$books = [
    "Hello world",
    "Hello world", 
    "Hello world"
];

// Loop through each book and display it
foreach ($books as $book) {
    echo "<p>" . htmlspecialchars($book) . "</p>";
}
?>