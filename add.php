<?php
require 'connect.php';
try{

    $title = "";
    $rating = "";
    $error = "";
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = trim($_POST['title'] ?? '');
        $rating = trim($_POST['rating'] ?? '');
        if ($title === '' || mb_strlen($name) > 100) {
            $error = "Enter title upto 100 characters";
        } else if (!is_numeric($rating) || $rating < 0 || $rating > 5) {
            $error = "Enter valid rating";
        }
        else {
            $sql = $pdo->prepare("INSERT INTO exam_movies (title, rating) VALUES (?,?)");
            $sql->execute([$title, $rating]);
            header("Location: index.php");
            exit;
        }   
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
    
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Movies</title>
    <link rel="stylesheet" href="style.css" type="text/css">

</head>

<body>
    <h1>Add Movies</h1>
    <div class="container">
    <form method="post" enctype="multipart/form-data">
        <?php if ($error): ?>
            <p style="color: red;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>
        <label for="title">Movie Title:</label><br>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>"><br>
        <label for="ratings">Choose rating: </label>
        <select name="rating">
            <option value="1">1</option> 
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
        </select> <br>
        <input type="submit" value="Submit">
    </form>
    </div>
</body>

</html>