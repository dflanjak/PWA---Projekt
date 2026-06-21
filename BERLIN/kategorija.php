<?php
include 'connect.php';

$kategorija = $_GET['kategorija'];

$query = "SELECT * FROM vijesti WHERE arhiva=0 AND kategorija='$kategorija'";
$result = mysqli_query($dbc, $query);
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title><?php echo $kategorija; ?></title>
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

<main class="container">

    <section class="category <?php if($kategorija == 'kultura') echo 'red'; ?>">

        <h2>
            <?php
            if ($kategorija == 'sport') {
                echo 'BERLIN-SPORT >';
            } else {
                echo 'KULTUR UND SHOW >';
            }
            ?>
        </h2>

        <div class="articles">

            <?php
            while ($row = mysqli_fetch_array($result)) {
            ?>

                <article>
                    <a href="clanak.php?id=<?php echo $row['id']; ?>">
                        <img src="img/<?php echo $row['slika']; ?>" alt="<?php echo $row['naslov']; ?>">
                        <p class="subtitle"><?php echo $row['sazetak']; ?></p>
                        <h3><?php echo $row['naslov']; ?></h3>
                    </a>
                </article>

            <?php
            }
            ?>

        </div>

    </section>

</main>

<footer>
    <div class="footer-container">
        <div class="footer-text">
            Weitere Online-Angebote der Axel Springer SE:<br>
            Dora Flanjak | dflanjak@tvz.hr | 2026
        </div>
    </div>
</footer>

</body>
</html>