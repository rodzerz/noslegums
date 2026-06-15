<?php

include "db.php";

if(isset($_POST["submit"])){

    $name = trim($_POST["name"]);
    $lastname = trim($_POST["lastname"]);
    $email = trim($_POST["email"]);
    $age = $_POST["age"];
    $dateofbirth = $_POST["dateofbirth"];
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];
    $gender = $_POST["gender"];

    if(
        !empty($name) &&
        !empty($lastname) &&
        !empty($email) &&
        !empty($age) &&
        !empty($dateofbirth) &&
        !empty($phone) &&
        !empty($password) &&
        !empty($gender)
    ){

        if(filter_var($email, FILTER_VALIDATE_EMAIL)){

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO userss
            (name, lastname, email, age, dateofbirth, phone, password, gender)
            VALUES
            ('$name','$lastname','$email','$age','$dateofbirth','$phone','$hashedPassword','$gender')";

            mysqli_query($conn, $sql);
        }
    }

    header("Location: index.php");
    exit();
}
?>