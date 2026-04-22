<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $imie = htmlspecialchars(trim($_POST["firstN"] ?? ""));
    $nazwisko  = htmlspecialchars(trim($_POST["lastN"] ?? ""));
    $email  = htmlspecialchars(trim($_POST["email"] ?? ""));
    $temat  = htmlspecialchars(trim($_POST["theme"] ?? ""));
    $text   = htmlspecialchars(trim($_POST["text"] ?? ""));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $blad = "Niepoprawny email!";
    } else {
        $data = "Imię: $imie | Nazwisko: $nazwisko | Email: $email | Temat: $temat | Wiadomość: $text\n";
        file_put_contents("dane.txt", $data, FILE_APPEND | LOCK_EX);
        header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
        exit;
    }
}
if (isset($_GET['blad'])) {
    echo "<p class='dane'>Dane pobrane ;)</p>";
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact form</title>
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="exam.png" type="image/x-icon">
</head>
<body>
    <header>
        <section>
            <h1>Skontaktujmy się!</h1>
            <p>Masz pytanie albo potrzebujesz pomocy? <br> Skontaktuj się z nami mailowo, telefonicznie albo przez formularz kontaktowy poniżej. Chętnie Ci pomożemy.</p><br>
            <p><i>Miło Cię słyszeć!</i></p>
        </section>
         <?php
            if (file_exists("dane.txt")) {
                $lines = file("dane.txt", FILE_IGNORE_NEW_LINES);
                if (count($lines) > 0) {
                    echo "<div class='wiadomosci'>";
                    echo "<h3>Wiadomości</h3>";
                    echo "<table>";
                    echo "<tr>
                            <th>Imię</th>
                            <th>Nazwisko</th>
                            <th>Email</th>
                            <th>Temat</th>
                            <th>Wiadomość</th>
                        </tr>";
                    echo "</div>";

                    foreach ($lines as $line) {
                        $parts = explode(" | ", $line);
                        echo "<tr>";
                        foreach ($parts as $part) {
                            $value = explode(": ", $part)[1] ?? "";
                            echo "<td>$value</td>";
                        }
                        echo "</tr>";
                    }

                    echo "</table>";
                }
            }
        ?>
    </header>

    <main>
    <section class="form">
        <form action="contact.php" method="post">
        <label for="imie">Uzupełnij</label> <img src="pink.jpg" alt=""> <br><br> 
        
        <input type="text" name="imie" placeholder="Wpisz imię" required>
        <input type="text" name="nazwisko" placeholder="Wpisz nazwisko" minlength="2" required>
        <input type="email" name="email" placeholder="Wpisz email" required>
        <input type="text" name="temat" placeholder="Temat wiadomości" minlength="4" required>
        <textarea name="wiadomosc" id="wiadomosc" placeholder="Napisz wiadomość..." required></textarea>

        <button type="submit" name="submit">Wyślij</button>
    </form>
    </section>   
    </main>
 
    <footer> <section class="stopka">
    <ul type="none">
        <li><a href="main.php">Strona główna</a></li>
        <li><a href="onas.php">O nas</a></li>
        <li><a href="kontakt.php">Kontakt</a></li>
        <li><a href="pdf/przykladowy-plik.pdf" download>Regulamin (PDF)</a></li>
        <li><a href="pdf/przykladowy-plik.pdf" download>Polityka prywatności (PDF)</a></li>
    </ul>
    <p>© 2026 wszystkie prawa są zastrzeżone</p>
</section></footer>
  

    
</body>
</html>