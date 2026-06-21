<?php
include 'connect.php';

$registriranKorisnik = false;
$msg = '';

if (isset($_POST['registracija'])) {

    $ime = $_POST['ime'];
    $prezime = $_POST['prezime'];
    $username = $_POST['username'];
    $lozinka = $_POST['pass'];
    $lozinkaRep = $_POST['passRep'];
    $razina = 0;

    if ($lozinka != $lozinkaRep) {
        $msg = 'Lozinke nisu iste!';
    } else {

        $hashed_password = password_hash($lozinka, CRYPT_BLOWFISH);

        $sql = "SELECT korisnicko_ime FROM korisnik WHERE korisnicko_ime = ?";
        $stmt = mysqli_stmt_init($dbc);

        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, 's', $username);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
        }

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $msg = 'Korisničko ime već postoji!';
        } else {

            $sql = "INSERT INTO korisnik (ime, prezime, korisnicko_ime, lozinka, razina)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = mysqli_stmt_init($dbc);

            if (mysqli_stmt_prepare($stmt, $sql)) {
                mysqli_stmt_bind_param($stmt, 'ssssi', $ime, $prezime, $username, $hashed_password, $razina);
                mysqli_stmt_execute($stmt);
                $registriranKorisnik = true;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Registracija</title>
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

<h1>Registracija korisnika</h1>

<?php
if ($registriranKorisnik == true) {
    echo '<p>Korisnik je uspješno registriran!</p>';
    echo '<p><a href="administrator.php">Idi na prijavu</a></p>';
} else {
?>

<p style="color:red;"><?php echo $msg; ?></p>

<form action="" method="POST">

    <div class="form-item">
        <label>Ime:</label>
        <input type="text" name="ime">
    </div>

    <div class="form-item">
        <label>Prezime:</label>
        <input type="text" name="prezime">
    </div>

    <div class="form-item">
        <label>Korisničko ime:</label>
        <input type="text" name="username">
    </div>

    <div class="form-item">
        <label>Lozinka:</label>
        <input type="password" name="pass">
    </div>

    <div class="form-item">
        <label>Ponovite lozinku:</label>
        <input type="password" name="passRep">
    </div>

    <div class="form-item">
        <button type="submit" name="registracija">Registriraj se</button>
    </div>

</form>

<?php
}
?>

</main>

<footer>
    <div class="footer-container">
        <div class="footer-text">
            Weitere Online-Angebote der Axel Springer SE:
        </div>
    </div>
</footer>

</body>
</html>