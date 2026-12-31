
<?php

require 'connect.php';

// Insert new book
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST['title'];
    $pages = $_POST['pages'];

    $sql = "INSERT INTO mock_books (title, pages)
            VALUES (:title, :pages)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':title' => $title,
        ':pages' => $pages
    ]);

    header("Location: index.php");
    exit();

}

// Read all books
$sql = "SELECT * FROM mock_books";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Mock Books</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>My Book Collection</h1>

    <form method="POST" action="index.php">

        <input
            type="text"
            name="title"
            placeholder="Enter book title"
            required
        >

        <input
            type="number"
            name="pages"
            placeholder="Enter pages"
            required
        >

        <button type="submit">Add Book</button>

    </form>


    <div class="container">

        <?php foreach ($books as $book): ?>

            <div class="card">

                <p>
                    Book ID:
                    <?php echo htmlspecialchars($book['bookID']); ?>
                </p>

                <p>
                    Title:
                    <?php echo htmlspecialchars($book['title']); ?>
                </p>

                <p>
                    Pages:
                    <?php echo htmlspecialchars($book['pages']); ?>
                </p>

            </div>

        <?php endforeach; ?>

    </div>

</body>
</html>
