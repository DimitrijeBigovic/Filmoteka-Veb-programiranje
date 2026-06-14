<?php
session_start();
require "connection.php";
global $conn;
if (isset($_GET['ajax'])) {
    $zanr = $_GET['zanr'];
    $sql_filter = "SELECT 
            f.id as film_id,
            f.naziv,
            f.godina,
            s.putanja,
            ROUND(AVG(r.ocjena), 2) AS avgOcjena,
            GROUP_CONCAT(DISTINCT z.naziv SEPARATOR ', ') AS zanrovi,
            GROUP_CONCAT(DISTINCT CONCAT(g.ime, ' ', g.prezime) SEPARATOR ', ') AS glumci
        FROM film f
        JOIN slika s ON s.id = f.slika_id
        LEFT JOIN recenzija r ON r.film_id = f.id
        LEFT JOIN film_zanr fz ON fz.film_id = f.id
        LEFT JOIN zanr z ON z.id = fz.zanr_id
        LEFT JOIN film_glumac fg ON fg.film_id = f.id
        LEFT JOIN glumac g ON g.id = fg.glumac_id
        WHERE z.id =$zanr
        GROUP BY f.id, f.naziv, f.godina, s.putanja ";

    $result_zanr_filter = $conn->query($sql_filter);


    if ($result_zanr_filter->num_rows == 0) {
        echo "<p style='color: white; font-size: 18px; padding: 20px'> Nema filmova za taj filter</p>";

    }
    while ($row_zanr_filter = $result_zanr_filter->fetch_assoc()) { ?>

            <div class="movie-card">
                <div class="movie-poster">
                    <?php if (!empty($row_zanr_filter['putanja'])) { ?>
                        <img alt="Poster" src="<?php echo $row_zanr_filter['putanja']; ?>">
                    <?php } else { ?>
                        <img alt="Poster" src="slike/default.jpg">
                    <?php } ?>
                    <div class="movie-rating">
                        <i class="fas fa-star"></i> <?php
                        if($row_zanr_filter['avgOcjena'] == null){
                            echo "Nema ocjenu";


                        }else{
                            echo $row_zanr_filter['avgOcjena'];
                        }

                        ?>
                    </div>
                </div>
                <div class="movie-info">
                    <h3><?php   echo $row_zanr_filter['naziv']; ?></h3>
                    <span class="movie-year"><?php echo $row_zanr_filter['godina'];  ?></span> · <span
                        class="movie-genre"><?php echo $row_zanr_filter['zanrovi'];  ?></span>
                    <p class="movie-cast"><strong>Uloge:</strong> <?php echo $row_zanr_filter['glumci'];  ?></p>
                    <a class="btn-details" href="film-detalji.php?id=<?php echo $row_zanr_filter['film_id'];  ?>">Pogledaj detalje</a>
                </div>
            </div>






<?php  }
    exit();

}

$sql = "SELECT 
            f.id as film_id,
            f.naziv,
            f.godina,
            s.putanja,
            ROUND(AVG(r.ocjena), 2) AS avgOcjena,
            GROUP_CONCAT(DISTINCT z.naziv SEPARATOR ', ') AS zanrovi,
            GROUP_CONCAT(DISTINCT CONCAT(g.ime, ' ', g.prezime) SEPARATOR ', ') AS glumci
        FROM film f
        JOIN slika s ON s.id = f.slika_id
        LEFT JOIN recenzija r ON r.film_id = f.id
        LEFT JOIN film_zanr fz ON fz.film_id = f.id
        LEFT JOIN zanr z ON z.id = fz.zanr_id
        LEFT JOIN film_glumac fg ON fg.film_id = f.id
        LEFT JOIN glumac g ON g.id = fg.glumac_id
        GROUP BY f.id, f.naziv, f.godina, s.putanja
 ";
$result = $conn->query($sql);
$sqlZanr = "SELECT z.naziv, z.id from zanr z ";
$result_zanr = $conn->query($sqlZanr);


include("index.html");