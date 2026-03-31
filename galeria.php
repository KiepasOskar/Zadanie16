<?php
    $conn = mysqli_connect(hostname: "localhost", username: "root", password: "", database: "galeria") or die("Błąd");
?>
<!DOCTYPE html>
<html lang="PL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Galeria</title>
</head>
<body>
    <header>
        <h1>Zdjęcia</h1>
    </header>
    <div class="left">
        <h2>Tematy zdjęć</h2>
        <ol>
            <li>Zwierzęta</li>
            <li>Krajobrazy</li>
            <li>Miasta</li>
            <li>Przyroda</li>
            <li>Samochody</li>
        </ol>
    </div>
    <div class="middle">

    <?php
        $sql = "SELECT plik, tytul, polubienia, imie, nazwisko
        FROM zdjecia
        INNER JOIN autorzy ON zdjecia.autorzy_id = autorzy.id
        ORDER BY nazwisko;";
        $result = $conn->query(query: $sql);
        while($row = $result -> fetch_array()) {
            echo "<div>";
                echo "<img src='$row[0]' alt='zdjecie'>";
                echo "<h3>$row[1]</h3>";
 
                if($row[2] > 40) {
                    echo "<p>Autor: $row[3] $row[4].<br>Wiele osob polubilo ten obraz</p>";
                }
                else {
                    echo "<p>Autor: $row[3] $row[4].</p>";
                }
                echo "<a href='$row[0]' download='$row[0]'>Pobierz</a>";
 
                echo "</div>";
        }
 
    ?>
 

    </div>
    <div class="right">
        <h2>Najbardziej lubiane</h2>

        <?php
                 $sql = "SELECT tytul, plik FROM zdjecia WHERE polubienia >= 100;";
                 $result = $conn->query(query: $sql);
                 while($row = $result -> fetch_array()) {
                    echo "<img src='$row[1]' alt='$row[0]'>";
                 }
            ?>

        <strong>Zobacz wszystkie nasze zdjęcia</strong>
    </div>
    <footer>
        <h5>Stronę wykonał: Kiepas Oskar 3P</h5>
    </footer>
</body>
</html>

<?php
$conn -> close();
?>