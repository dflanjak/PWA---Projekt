<?php
include 'connect.php';

$picture = $_FILES['pphoto']['name'];
$title = $_POST['title'];
$about = $_POST['about'];
$content = $_POST['content'];
$category = $_POST['category'];
$date = date('d.m.Y.');

if (isset($_POST['archive'])) {
    $archive = 1;
} else {
    $archive = 0;
}

$target_dir = 'img/' . $picture;
move_uploaded_file($_FILES["pphoto"]["tmp_name"], $target_dir);

$sql = "INSERT INTO vijesti
(datum, naslov, sazetak, tekst, slika, kategorija, arhiva)
VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_stmt_init($dbc);

if (mysqli_stmt_prepare($stmt, $sql)) {

    mysqli_stmt_bind_param(
        $stmt,
        'ssssssi',
        $date,
        $title,
        $about,
        $content,
        $picture,
        $category,
        $archive
    );

    mysqli_stmt_execute($stmt);
}

mysqli_close($dbc);

header("Location: index.php");
exit();
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="top-line"></div>
    <div class="logo">BZ</div>

    <nav>
        <a href="index.php">HOME</a>
        <a href="#">BERLIN-SPORT</a>
        <a href="#">KULTUR UND SHOW</a>
        <a href="unos.php">ADMINISTRACIJA</a>
    </nav>
</header>

<main class="article-page">

    <article class="single-article">

        <p class="category">
            <?php echo $category; ?>
        </p>

        <h1>
            <?php echo $title; ?>
        </h1>

        <p>OBJAVLJENO: <?php echo $date; ?></p>

        <section class="slika">
            <img src="img/<?php echo $picture; ?>" alt="Slika vijesti">
        </section>

        <section class="about">
            <p>
                <?php echo $about; ?>
            </p>
        </section>

        <section class="sadrzaj">
            <p>
                <?php echo $content; ?>
            </p>
        </section>

    </article>

</main>

<footer>
    <div class="footer-container">
        <div class="footer-text">
            <p>Weitere Online-Angebote der Axel Springer SE:</p>
            <p>Dora Flanjak | dflanjak@tvz.hr | 2026</p>
        </div>
    </div>
</footer>

</body>
</html>