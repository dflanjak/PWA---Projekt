<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Unos vijesti</title>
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

<main class="form-container">

<form name="unosVijesti" action="skripta.php" method="POST" enctype="multipart/form-data">

    <div class="form-item">
        <label for="title">Naslov vijesti</label>
        <input type="text" name="title" id="title">
    </div>

    <div class="form-item">
        <label for="about">Kratki sadržaj vijesti</label>
        <textarea name="about" id="about" cols="30" rows="10"></textarea>
    </div>

    <div class="form-item">
        <label for="content">Sadržaj vijesti</label>
        <textarea name="content" id="content" cols="30" rows="10"></textarea>
    </div>

    <div class="form-item">
        <label for="pphoto">Slika:</label>
        <input type="file" accept="image/jpg,image/gif,image/png,image/jpeg" class="input-text" name="pphoto" id="pphoto">
    </div>

    <div class="form-item">
        <label for="category">Kategorija vijesti</label>
        <select name="category" id="category">
            <option value="sport">Sport</option>
            <option value="kultura">Kultura</option>
        </select>
    </div>

    <div class="form-item">
        <label>Spremiti u arhivu?</label>
        <input type="checkbox" name="archive">
    </div>

    <div class="form-item">
        <button type="submit">Prihvati</button>
    </div>

</form>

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