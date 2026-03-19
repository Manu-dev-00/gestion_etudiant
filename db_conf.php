<?php
define('HOSTNAME', 'localhost');
define('USERNAME', 'root');
define('PASSWORD', '');
define('DB', 'gestion_etudiant');

$connection = mysqli_connect(HOSTNAME, USERNAME, PASSWORD, DB);

if($connection){
    // echo " JE SUIS CONNECTE";
} else {
    // echo " CONNECTION ECHOUEE";
}     

?>