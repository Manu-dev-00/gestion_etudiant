<?php
    include("db_conf.php");
    // Récupération des données du formulaire
    echo print_r($_POST);
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $date_naissance = $_POST['date_naissance'];
    $sexe = $_POST['sexe'];
    $niveau = $_POST['niveau'];
    $specialite = $_POST['specialite'];
// Requête d'insertion dans la base de données
    $query_insert = " INSERT INTO etudiant (nom,prenom,date_naissance,sexe,niveau,specialite_id)
                      VALUES ('$nom','$prenom','$date_naissance','$sexe','$niveau','$specialite')";
    $query_result = mysqli_query($connection ,$query_insert);
// Exécution de la requête
    if ($query_result) {
        header('location:index.php?message=Etudiant inséré avec succès');
    } else {
        die("Erreur de requête : " . mysqli_error($connection));
    }
    ?>
    








?>