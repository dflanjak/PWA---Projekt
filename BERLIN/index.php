<?php
include 'connect.php';
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>BZ</title>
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

    <section id="sport" class="category">
    <h2>BERLIN-SPORT &gt;</h2>

    <div class="articles">

        <?php
        $query = "SELECT * FROM vijesti WHERE arhiva=0 AND kategorija='sport' LIMIT 3";
        $result = mysqli_query($dbc, $query);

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

    <section id="kultura" class="category red">
    <h2>KULTUR UND SHOW &gt;</h2>

    <div class="articles">

        <?php
        $query = "SELECT * FROM vijesti WHERE arhiva=0 AND kategorija='kultura' LIMIT 3";
        $result = mysqli_query($dbc, $query);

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
            <p>Weitere Online-Angebote der Axel Springer SE:</p>
            <p>Dora Flanjak | dflanjak@tvz.hr | 2026</p>
        </div>
    </div>
</footer>

</body>
</html>