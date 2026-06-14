<?php
session_start();
require "connection.php";
global $conn;


if (isset($_GET['ajax'])) {
    $sort = $_GET['sortBy'];
    $zanr = $_GET['zanr'];
    $godina = $_GET['godina'];
    $sql_filter = "SELECT 
            f.id as film_id,
            f.naziv,
            f.godina,
            s.putanja,
            ROUND(AVG(r.ocjena), 2) AS ocjenaAVG
        FROM film f
        JOIN slika s ON s.id = f.slika_id
        LEFT JOIN recenzija r ON r.film_id = f.id
        LEFT JOIN film_zanr fz ON fz.film_id = f.id
        WHERE 1=1 
        
 ";
    if (!empty($godina)) {
        $sql_filter .= " AND f.godina LIKE '$godina%'";
    }
    if (!empty($zanr)) {
        $sql_filter .= " AND fz.zanr_id = '$zanr'";
    }

    $sql_filter .= "    
        GROUP BY f.id, f.naziv, f.godina, s.putanja ";


    if ($sort == "ocjena") {
        $sql_filter .= " ORDER BY ocjenaAvg DESC";
    } else if ($sort == "naziv") {
        $sql_filter .= " ORDER BY naziv ASC";
    } else if ($sort == "novo") {
        $sql_filter .= " ORDER BY f.godina DESC";
    }
    $result_film = $conn->query($sql_filter);
    if (!$result_film) {
        echo "<p> Doslo je do greske :" . $conn->error . "</p>";
        exit();
    }
    if ($result_film->num_rows == 0) {
        echo "<p style='color: white; font-size: 18px; padding: 20px'> Nema filmova za taj filter</p>";
    }
    while ($rowFilm = $result_film->fetch_assoc()) { ?>

        <div class="movie-card">
            <div class="movie-poster">
                <?php if (!empty($rowFilm['putanja'])) { ?>
                    <img alt="Poster" src="<?php echo $rowFilm['putanja']; ?>">
                <?php } else { ?>
                    <img alt="Poster" src="slike/default.jpg">
                <?php } ?>
                <div class="movie-rating"><i class="fas fa-star"></i> <?php
                    if ($rowFilm['ocjenaAVG'] == null) {
                        echo "Nema ocjenu";
                    } else {
                        echo $rowFilm['ocjenaAVG'];
                    }

                    ?></div>
            </div>
            <div class="movie-info">
                <h3><?php echo $rowFilm['naziv'] ?></h3>
                <span class="movie-year"><?php echo $rowFilm['godina'] ?></span>
                <a class="btn-details" href="film-detalji.php?id=<?php echo $rowFilm['film_id'] ?>">Detaljnije</a>
            </div>
        </div>

    <?php }
    exit();


}

$sql = "SELECT f.id as film_id,f.naziv, f.godina, s.putanja ,s.id as slika_ID, ocjena.ocjenaAVG
FROM film f 
JOIN slika s ON f.slika_id=s.id  
left join (SELECT 
        film_id,
        ROUND(AVG(ocjena), 2) AS ocjenaAVG
    FROM recenzija
    GROUP BY film_id) as ocjena ON ocjena.film_id=f.id ";
$result_film = $conn->query($sql);
if (!$result_film) {
    die("SQL greska: " . $conn->error);
}


$sqlZanr = "SELECT z.naziv, z.id from zanr z ";
$result_zanr = $conn->query($sqlZanr);


include("filmovi.html");