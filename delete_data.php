<?php
   include('db_conf.php');
   if(isset($_GET['id'])){
       $id = $_GET['id'];

       $query_delete =" delete from `etudiant` WHERE `id` = '{$id}'";
       $query_result = mysqli_query($connection, $query_delete);
      
       if($query_result){
        header('location:index.php?message=Donnée Supprimée avec succès');
       }else{
        die("Query Failed".mysql_error());
       }
   }
           
?>
    








?>