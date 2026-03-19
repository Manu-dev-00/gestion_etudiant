<!-- operation de recuperation etudiant -->

<?php 
    include'db_conf.php';
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $query = "SELECT * FROM etudiant WHERE id = {$id}";
        $query_result = mysqli_query($connection, $query);
        if($query_result){
            $etudiant = mysqli_fetch_assoc($query_result);
            $query_specialite = "SELECT * FROM specialite WHERE id = {$etudiant['specialite_id']}";
            $result = mysqli_query($connection,$query_specialite);

            if ($result){
                $specialite = mysqli_fetch_assoc($result);
            }
            
        }
    }

?>
<!-- operation de modification etudiant -->
<?php 
 if(isset($_POST['modif'])){ 
            if(isset($_GET['eid'])){  
                 $eid = $_GET['eid'] ;
   $nom = $_POST['nom'];
   $prenom = $_POST['prenom'];
   $date_naissance = $_POST['date_naissance'];
   $sexe = $_POST['sexe'];
   $niveau = $_POST['niveau'];
   $specialite = $_POST['specialite'];

   $query_update = " update etudiant set nom='$nom',prenom='$prenom',date_naissance='$date_naissance',sexe='$sexe',niveau='$niveau',specialite_id='$specialite'where id=$eid ";
   $query_result = mysqli_query($connection ,$query_update);

   if ($query_result) {
       header('location:index.php?message=Données modifiée avec succès');
   } else {
       die("Query Failed". mysqli_error($connection));
   }
 }
 }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="style.css">
    <title>DASHBORD</title>
</head>
<body>
<h1 class="pagehead">MODIFICATION </h1>
    <div class="conteneur">
    <form action="update.php?eid=<?php echo($etudiant['id'])?>" method="POST">
    <div class="modal-body">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" name="nom" value="<?php echo($etudiant['nom'])?>" class="form-control">
                </div>
                <div class="form-group">
                    <label for="prenom">prenom</label>
                    <input type="text" name="prenom" value="<?php echo($etudiant['prenom'])?>" class="form-control">
                </div>
                <div class="form-group">
                    <label for="date">date de naissance</label>
                    <input type="date" name="date_naissance" value="<?php echo($etudiant['date_naissance'])?>" class="form-control">
                </div>
                <div class="form-group">
                    <label for="sexe">sexe</label>
                    <select class="form-select" arial-label = "Default select" name="sexe">
                        <option <?php echo($etudiant['sexe'] == 'M' )? 'selected' : ''?> value="M" >Masculin</option>
                        <option <?php echo($etudiant['sexe'] == 'F' )? 'selected' : ''?> value="F">Feminin</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="niveau">Niveau</label>
                    <select class="form-select" arial-label = "Default select" name="niveau">
                        <option <?php echo($etudiant['niveau'] == 'B1' )? 'selected' : ''?> value="B1" >B1</option>
                        <option  <?php echo($etudiant['niveau'] == 'B2' )? 'selected' : ''?>value="B2" >B2</option>
                        <option  <?php echo($etudiant['niveau'] == 'B3' )? 'selected' : ''?>value="B3" >B3</option>
                        <option <?php echo($etudiant['niveau'] == 'M1' )? 'selected' : ''?> value="M1" >M1</option>
                        <option <?php echo($etudiant['niveau'] == 'M2' )? 'selected' : ''?> value="M2">M2</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="specialite">spécialité</label>
                    <select class="form-select" arial-label = "Default select" name="spécialité">
                        <option selected value="<?php echo($specialite['id']);?> "><?php echo($specialite['labelle'])?></option>
                        <?php 
                            $specialite_query = "select * from specialite where id <> {$specialite['id']} ";
                            $query_result = mysqli_query($connection, $specialite_query);
                            if($query_result){
                                while($specialite = mysqli_fetch_assoc($query_result)) {
                                    ?>
                                    <option value="<?php echo($specialite['id']) ?>" ><?php echo($specialite['labelle'])?></option>
                                    <?php
                                }
                            }
                        ?>
                    </select>
                </div>
                </div>
                <div class="form-group">
                    <br>
                            <input type="submit"  name ="modif" value="MODIFIER" class="btn btn-primary">

                </div>
    </form>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</html>
