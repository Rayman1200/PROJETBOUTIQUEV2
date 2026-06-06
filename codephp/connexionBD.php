    <?php
    // Connexion à la base de données PostgreSQL
    $host = 'localhost';
    $port = '5432';
    $dbname = 'sitedevente';
    $user = 'postgres';
    $password = 'raymond2008';

    $conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");
    if (!$conn) {
        die("Échec de la connexion à PostgreSQL : " . pg_last_error());
    }
    session_start();
    ?>
<?php
function coupertexte($texte,$limite){
    if(mb_strlen($texte) > $limite){
        return mb_substr($texte,0,$limite). "...";
    }else{
        return $texte;
    }
}?>