<?php

$user = "root"; 
$password = "root"; 
$dsn = "mysql:host=localhost;port=8889";

$pdo = new PDO($dsn, $user, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //Per mostrarmi gli errori 

// Create database and use it 
$pdo->exec("CREATE DATABASE IF NOT EXISTS db");
$pdo->exec("USE db");

//Create a table 
$pdo->exec("CREATE TABLE IF NOT EXISTS user(
    idUser INT AUTO_INCREMENT PRIMARY KEY,
    name varchar(30) NOT NULL,
    surname varchar(30) NOT NULL,
    email varchar(50) NOT NULL,
    password varchar(255) NOT NULL
)");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <h3>Registrati!</h3>
    <form action="" method="POST">
        <label for="">Name: </label> <input type="text" name="name">
        <br><label for="">Surname: </label> <input type="text" name="surname">
        <br><label for="">Password: </label> <input type="password" name="password">
        <br><label for="">E-mail: </label> <input type="email" name="email">
        <br><input type="submit" value="SUBMIT" name="submit">
    </form>

    <?php
        if( $_SERVER["REQUEST_METHOD"] === "POST"  &&  isset($_POST["submit"]) ){
            $name = $_POST["name"];
            $surname = $_POST["surname"];
            $email = $_POST["email"];
            $password = $_POST["password"];

            /*
            $pdo->exec(
                "INSERT INTO user(name, surname, email, password) VALUES ('$name', '$surname', '$email', '$password')"
            ); 
            */

            $password = password_hash( $password, PASSWORD_DEFAULT ); 

            $stmt = $pdo->prepare(
                "INSERT INTO user (name, surname, email, password)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->execute( [$name, $surname, $email, $password] ); 
            
            // Adesso sto facendo una richiesta GET e non più POST 
            header("Location: index_home.php"); 
            exit; 
        }
    ?>

    <h2>Select della tabella 'user': </h2>
    <?php

        $stmt = $pdo->query("SELECT * FROM user");

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo $row["idUser"] . " - ";
            echo $row["name"] . " - ";
            echo $row["surname"] . " - ";
            echo $row["email"] . "<br>";
        }

    ?>

</body>
</html>