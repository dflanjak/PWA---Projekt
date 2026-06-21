<?php
include 'connect.php';

$id = $_GET['id'];

$query = "SELECT * FROM vijesti WHERE id=$id";
$result = mysqli_query($dbc, $query);
$row = mysqli_fetch_array($result);
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title><?php echo $row['naslov']; ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="top-line"></div>
    <div class="logo">BZ</div>

    <nav>
        <a href="index.php">HOME</a>
        <a href="kategorija.php?kategorija=sport">BERLIN-SPORT</a>
        <a href="kategorija.php?kategorija=kultura">KULTUR UND SHOW</a>
        <a href="administrator.php">ADMINISTRACIJA</a>
    </nav>
</header>

<main class="article-page">

    <article class="single-article">

        <p class="category">
            <?php echo strtoupper($row['kategorija']); ?>
        </p>

        <h1>
            <?php echo $row['naslov']; ?>
        </h1>

        <p>OBJAVLJENO: <?php echo $row['datum']; ?></p>

        <section class="slika">
            <img src="img/<?php echo $row['slika']; ?>" alt="Slika vijesti">
        </section>

        <section class="about">
            <p>
                <?php echo $row['sazetak']; ?>
            </p>
        </section>

        <section class="sadrzaj">
            <p>
                <?php echo $row['tekst']; ?>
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