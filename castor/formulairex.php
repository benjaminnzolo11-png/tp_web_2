<?php

$conn = new mysqli("localhost", "root", "","castor");

if($conn->connect_error)
    {
        die("connexion MAPAPA : " . $conn->connect_error);
    }

$nom = $_POST['nom'];
$postnom = $_POST['postnom'];
$prenom = $_POST['prenom'];
$lieu = $_POST['lieu'];
$date_naissance = $_POST['date_naissance'];
$adresse = $_POST['adresse'];
$nationalite = $_POST['nationalite'];
$ecole_provenance = $_POST['ecole_provenance'];
$niveau = $_POST['niveau'];
$classe = $_POST['classe'];
$nom_pere = $_POST['nom_pere'];
$profession_pere = $_POST['profession_pere'];
$tel_pere = $_POST['tel_pere'];
$nom_mere = $_POST['nom_mere'];
$profession_mere = $_POST['profession_mere'];
$tel_mere = $_POST['tel_mere'];
$nom_tuteur = $_POST['nom_tuteur'];
$profession_tuteur = $_POST['profession_tuteur'];
$tel_tuteur = $_POST['tel_tuteur'];
$adresse_tuteur = $_POST['adresse_tuteur'];
$date = date("Y-m-d");

$stmt = $conn->prepare("INSERT INTO inscription (
    Nom_E, Post_E, Prenom_E, Lieu_N, Date_N, Adresse_E, Nationnalite_E,
    Ecole_P, Niveau_S, Classe_D, Nom_P, Profession_P, Tel_P,
    Nom_M, Profession_M, Tel_M, Nom_T, Profession_T, Tel_T,
    Adresse_T, Date_Inscrip
) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");


if($stmt === false){ 
    die("error " .$conn->error);
}

$stmt->bind_param(
    "sssssssssssssssssssss",
    $nom,
    $postnom,
    $prenom,
    $lieu,
    $date_naissance,
    $adresse,
    $nationalite,
    $ecole_provenance,
    $niveau,
    $classe,
    $nom_pere,
    $profession_pere,
    $tel_pere,
    $nom_mere,
    $profession_mere,
    $tel_mere,
    $nom_tuteur,
    $profession_tuteur,
    $tel_tuteur,
    $adresse_tuteur,
    $date
);


if ($stmt->execute())
    {
        echo "<form action='Index.html' method='POST'>
                <br><br><br><br><br><br><br><br><br><br><br><br>
                <br>
                <button type='submit' style='margin-left:45%; padding: 20px; background: linear-gradient(rgb(199, 197, 172),rgb(212, 193, 193));'>Operation Reussie</button>
              </form>";
    }
else
    {
        echo "MAPAPA";
    } 

$stmt ->close();
$conn ->close();
