<?php
session_start();
require "connection.php";
global $conn;
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}
if ($search == "") {
    exit;
}


$searchParam = "%" . $search . "%";
$sql_prep = "SELECT 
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
        WHERE f.naziv Like ? or z.naziv LIKE ? or g.ime LIKE ? or g.prezime LIKE ?
        GROUP BY f.id, f.naziv, f.godina, s.putanja";
$sql_prep = $conn->prepare($sql_prep);
$sql_prep->bind_param("ssss", $searchParam, $searchParam, $searchParam, $searchParam);
$sql_prep->execute();
$result = $sql_prep->get_result();
if ($result->num_rows == 0) {
    echo "<p style='color: white;'>NEMA PRONADJENIH FILMOVA </p>";
    exit();

}
while ($row = $result->fetch_assoc()) {
    ?>
    <div class="movie-card">
        <div class="movie-poster">
            <?php if (!empty($row['putanja'])) { ?>
                <img src="<?php echo $row['putanja']; ?>" alt="Poster">
            <?php } else { ?>
                <img src="slike/default.jpg" alt="Poster">
            <?php } ?>
            <div class="movie-rating">
                <i class="fas fa-star"></i> <?php
                if ($row['avgOcjena'] == null) {
                    echo "Nema ocjenu";


                } else {
                    echo $row['avgOcjena'];
                }

                ?>
            </div>
        </div>
        <div class="movie-info">
            <h3><?php echo $row['naziv']; ?></h3>
            <span class="movie-year"><?php echo $row['godina']; ?></span> · <span
                    class="movie-genre"><?php echo $row['zanrovi']; ?></span>
            <p class="movie-cast"><strong>Uloge:</strong> <?php echo $row['glumci']; ?></p>
            <a href="film-detalji.php?id=<?php echo $row['film_id']; ?>" class="btn-details">Pogledaj detalje</a>
        </div>
    </div>


    <?php
}
?>
