<?php include('db_conf.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashbord</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="style.css"></link>
</head>
<body> 
    <h1 class="pagehead">
    GESTION DES ETUDIANTS  
    </h1>
    <!-- Button trigger modal -->
<div class="contener">
    <h2 style="float: LEFT;">
        LES ETUDIANTS
    </h2>
<button type="button" style="float: right;"    class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
  Ajouter
</button>
<table class="table table-bordered table-hover table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prenom</th>
                <th>Date de nissance</th>
                <th>operation</th>
            </tr>
        </thead>
        <tbody>
        <?php
                        $query = "SELECT * FROM etudiant ";
                        $query_result = mysqli_query($connection, $query);
                        if($query_result){
                            while($etudiants = mysqli_fetch_assoc($query_result)) {
                                ?>
                                <tr>
                            <td> <?php echo($etudiants['id']) ?></td>
                            <td> <?php echo($etudiants['nom']) ?></td>
                            <td><?php echo($etudiants['prenom']) ?></td>
                            <td><?php echo($etudiants['date_naissance']) ?></td>
                            <td><a class="btn btn-primary" href="update.php?id=<?php echo($etudiants['id']) ?>">Modifier</a><a class="btn btn-danger" href="delete_data.php?id=<?php echo($etudiants['id']) ?>">Supprimer</a></td>
                            

                         </tr>
                                <?php

                            }
                        }
                    ?>
        </tbody>
    </table>
    <?php
      if(isset($_GET['message'])){
         echo '<h4>' .$_GET["message"] .'</h4>';      }
      ?>
</div>
   

  <!-- Modal -->
  <form method="POST" action="add_data.php">
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">INSCRIPTION</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- FORMULAIRE -->
        <div class="form-group">
            <label for="nom">nom</label>
            <input type="texte" name="nom" class="form-control">
        </div>
        <div class="form-group">
            <label for="prenom">prenom</label>
            <input type="texte" name="prenom" class="form-control">
        </div>

        <div class="form-group">
            <label for="date_naissance">Date Naissance</label>
            <input type="date" name="date_naissance" class="form-control">
        </div>
        <!-- sex -->
        <div class="form-group">
            <label for="nom">Sexe</label>
            <select class="form-select" aria-label="Default select" name="sexe">
                <option selected>selectionnez</option>
                <option value="M">Masculin</option>
                <option value="F">Feminin</option>
            </select>
        </div>
            <!-- niveau -->
        <div class="form-group">
            <label for="nom">niveau</label>
            <select class="form-select" aria-label="Default select" name="niveau">
                <option selected>selectionnez</option>
                <option value="B1">B1</option>
                <option value="B2">B2</option>
                <option value="B3">B3</option>
                <option value="M4">M1</option>
                <option value="M5">M2</option>
            </select>
        </div>
        <!-- specialite -->
        <div class="form-group">
            <label for="nom">Specialité</label>
            <select class="form-select" aria-label="Default select" name="specialite">
                <option selected>selectionnez</option>
                <?php 
                 $specialite_query ="select * from specialite";
                 $query_result =mysqli_query($connection, $specialite_query);

                 if($query_result){
                    while($specialite = mysqli_fetch_assoc($query_result)){
                        ?>
                              <option value="<?php echo($specialite['id'] );?>" > <?php 
                              echo($specialite['labelle']); ?> </option>
                              

                        <?php 
                    }
                 }
                ?>
                
            </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <input type="submit" class="btn btn-primary" value="ajouter">
      </div>
    </div>
  </div>
</div>
</form>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</html>