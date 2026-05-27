<?php

$conn = new mysqli("localhost","root", "","castor");

if($conn->connect_error)
    {
        die("connexion MAPAPA : " . $conn->connect_error);
    }

$sql = "SELECT 
    Nom_E,
    Post_E,
    Prenom_E,
    Niveau_S, 
    Classe_D, 
    Nom_P, 
    Tel_P,
    Date_Inscrip FROM inscription";

$result = $conn->query($sql);

?>

    
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Accueil</title>
</head>

<body>
    <header>
        <div class="bande_logo">
            <div class="logo">
            </div>
            <div class="nom_ecole">
                <p>Castor School une première en matière éducative le number one en RDC</p>
            </div>
        </div>
        <div class="navigation">
            <nav>
                <a href="index.html">Accueil</a>
                <a href="formulaire.html">Inscription</a>
                <a href="">A propos</a>
            </nav>
        </div>
    </header>
    <main>
       <section class="services">
        <div class="tForm">
            <h1>Liste des inscrits</h1>
        </div>
    <table>
      <thead>
        <tr>
          <th>Nom</th>
          <th>Post-Nom</th>
          <th>Prénom</th>
          <th>Niveau</th>
          <th>Classe</th>
          <th>~Parent</th>
          <th>Contact</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
<?php
        if ($result->num_rows > 0) { 
            while($row = $result->fetch_assoc()) { 
                echo "<tr>";
                echo "<td> $row[Nom_E] </td>";
                echo "<td> $row[Post_E] </td>"; 
                echo "<td> $row[Prenom_E] </td>";
                echo "<td> $row[Niveau_S] </td>";
                echo "<td> $row[Classe_D] </td>";
                echo "<td> $row[Nom_P] </td>";
                echo "<td> $row[Tel_P] </td>";
                echo "<td> $row[Date_Inscrip] </td>";
                echo "</tr>";
            }
        } else 
 
        {
           echo "<p style='font-size: 30px; color: red; text-align: center'>Aucun n'élève inscrit </p>";
        }
       
?>
      </tbody>
    </table>
  </section>
    </main>
    <footer>
        &copy; Castor school -- Tout droits réservé
    </footer>
</body>

</html>

<?php
    $conn->close();
?>