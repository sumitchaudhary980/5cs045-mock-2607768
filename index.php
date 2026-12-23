<?php
require 'connect.php';

try {
       $sql = $pdo->prepare('SELECT * FROM exam_movies');
       $sql->execute();
       $movies = $sql->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css" type="text/css">
    <title>Movie Ratings</title>
</head>

<body>


    <section>

        <h1>Movie Ratings</h1>
        <div class="card">
        <?php foreach($movies as $movie) :?>

  <div class="grid-container">
    <h4><b>Title:<?= htmlspecialchars($movie['title']) ?></b></h4>
    <p>Rating: <?= htmlspecialchars($movie['rating']) ?></p>
  </div>
<?php endforeach; ?>
<br>

<a href="add.php">Add Movies</a>
</div>
</body>
</html>

