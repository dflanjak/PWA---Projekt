<?php
session_start();
include 'connect.php';
define('UPLPATH', 'img/');

$uspjesnaPrijava = false;
$admin = false;
$poruka = '';

if (isset($_POST['prijava'])) {
    $prijavaImeKorisnika = $_POST['username'];
    $prijavaLozinkaKorisnika = $_POST['lozinka'];

    $sql = "SELECT korisnicko_ime, lozinka, razina FROM korisnik WHERE korisnicko_ime = ?";
    $stmt = mysqli_stmt_init($dbc);

    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, 's', $prijavaImeKorisnika);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        mysqli_stmt_bind_result($stmt, $imeKorisnika, $lozinkaKorisnika, $levelKorisnika);
        mysqli_stmt_fetch($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0 && password_verify($prijavaLozinkaKorisnika, $lozinkaKorisnika)) {
            $uspjesnaPrijava = true;

            $_SESSION['username'] = $imeKorisnika;
            $_SESSION['level'] = $levelKorisnika;

            if ($levelKorisnika == 1) {
                $admin = true;
            }
        } else {
            $poruka = 'Neispravno korisničko ime ili lozinka. Morate se prvo registrirati.';
        }
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: administrator.php");
}

if (isset($_POST['delete']) && isset($_SESSION['level']) && $_SESSION['level'] == 1) {
    $id = $_POST['id'];
    $query = "DELETE FROM vijesti WHERE id=$id";
    mysqli_query($dbc, $query);
}

if (isset($_POST['update']) && isset($_SESSION['level']) && $_SESSION['level'] == 1) {
    $picture = $_FILES['pphoto']['name'];
    $title = $_POST['title'];
    $about = $_POST['about'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $archive = isset($_POST['archive']) ? 1 : 0;
    $id = $_POST['id'];

    if ($picture != '') {
        $target_dir = 'img/' . $picture;
        move_uploaded_file($_FILES["pphoto"]["tmp_name"], $target_dir);

        $query = "UPDATE vijesti SET naslov='$title', sazetak='$about', tekst='$content', slika='$picture', kategorija='$category', arhiva='$archive' WHERE id=$id";
    } else {
        $query = "UPDATE vijesti SET naslov='$title', sazetak='$about', tekst='$content', kategorija='$category', arhiva='$archive' WHERE id=$id";
    }

    mysqli_query($dbc, $query);
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Administracija</title>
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

<h1>Administracija</h1>

<?php
if ((isset($_SESSION['username']) && $_SESSION['level'] == 1) || ($uspjesnaPrijava == true && $admin == true)) {
?>

<p>Prijavljeni ste kao: <?php echo $_SESSION['username']; ?></p>
<p><a href="administrator.php?logout=1">Odjava</a></p>

<div class="admin-buttons">
    <a href="unos.php" class="new-article-button">+ Unos nove vijesti</a>
</div>

<?php
$query = "SELECT * FROM vijesti";
$result = mysqli_query($dbc, $query);

while ($row = mysqli_fetch_array($result)) {
?>

<form enctype="multipart/form-data" action="administrator.php" method="POST">

    <div class="form-item">
        <label>Naslov vijesti:</label>
        <input type="text" name="title" value="<?php echo $row['naslov']; ?>">
    </div>

    <div class="form-item">
        <label>Kratki sadržaj vijesti:</label>
        <textarea name="about" cols="30" rows="10"><?php echo $row['sazetak']; ?></textarea>
    </div>

    <div class="form-item">
        <label>Sadržaj vijesti:</label>
        <textarea name="content" cols="30" rows="10"><?php echo $row['tekst']; ?></textarea>
    </div>

    <div class="form-item">
        <label>Slika:</label>
        <input type="file" name="pphoto">
        <br><br>
        <img src="<?php echo UPLPATH . $row['slika']; ?>" width="100">
    </div>

    <div class="form-item">
        <label>Kategorija vijesti:</label>
        <select name="category">
            <option value="sport" <?php if ($row['kategorija'] == 'sport') echo 'selected'; ?>>Sport</option>
            <option value="kultura" <?php if ($row['kategorija'] == 'kultura') echo 'selected'; ?>>Kultura</option>
        </select>
    </div>

    <div class="form-item">
        <label>
            Spremiti u arhivu:
            <input type="checkbox" name="archive" <?php if ($row['arhiva'] == 1) echo 'checked'; ?>>
            Arhiviraj?
        </label>
    </div>

    <div class="form-item">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <button type="reset">Poništi</button>
        <button type="submit" name="update">Izmjeni</button>
        <button type="submit" name="delete">Izbriši</button>
    </div>

</form>

<hr>

<?php
}
?>

<?php
} else if ($uspjesnaPrijava == true && $admin == false) {
    echo '<p>Bok ' . $imeKorisnika . '! Uspješno ste prijavljeni, ali niste administrator.</p>';
} else if (isset($_SESSION['username']) && $_SESSION['level'] == 0) {
    echo '<p>Bok ' . $_SESSION['username'] . '! Uspješno ste prijavljeni, ali niste administrator.</p>';
} else {
?>

<p style="color:red;"><?php echo $poruka; ?></p>

<form action="administrator.php" method="POST">

    <div class="form-item">
        <label>Korisničko ime:</label>
        <input type="text" name="username">
    </div>

    <div class="form-item">
        <label>Lozinka:</label>
        <input type="password" name="lozinka">
    </div>

    <div class="form-item">
        <button type="submit" name="prijava">Prijava</button>
    </div>

</form>

<p>Nemate račun? <a href="registracija.php">Registrirajte se</a></p>

<?php
}
?>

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