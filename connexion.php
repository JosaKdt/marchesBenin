<?php 
    
    $hostname = "localhost";
    $username = "root";
    $password = "";
    $database = "marchesbenin";



    $connexion = mysqli_connect(hostname: $hostname, username: $username, password: $password, database: $database);    
    

    if(!$connexion){
        die("Connexion échouée: " . mysqli_connect_error());
    }

?>