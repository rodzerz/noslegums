<?php
include "db.php";
?>

<!DOCTYPE html>
<html lang="lv">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lietotāju sistēma</title>

<style>
body{
    font-family: Arial, sans-serif;
    max-width: 1000px;
    margin: 20px auto;
}

h2{
    margin-top: 20px;
}

input, select{
    width: 100%;
    padding: 10px;
    margin: 5px 0;
    box-sizing: border-box;
}

button{
    padding: 10px 20px;
    cursor: pointer;
}

table{
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table, th, td{
    border: 1px solid black;
}

th, td{
    padding: 10px;
    text-align: left;
}

.error{
    color: red;
    margin: 5px 0;
}
</style>

</head>
<body>

<h2>Pievienot lietotāju</h2>

<form action="add_user.php" method="POST">

    <input
        type="text"
        name="name"
        placeholder="Name"
        required
        pattern="[A-Za-zĀ-Žā-ž]+"
        title="Drīkst izmantot tikai burtus">

    <input
        type="text"
        name="lastname"
        placeholder="Lastname"
        required
        pattern="[A-Za-zĀ-Žā-ž]+"
        title="Drīkst izmantot tikai burtus">

    <input
        type="email"
        name="email"
        placeholder="Email"
        required>

    <input
        type="number"
        name="age"
        placeholder="Age"
        min="18"
        max="120"
        required>

    <input
        type="date"
        name="dateofbirth"
        required>

    <input
        type="text"
        name="phone"
        placeholder="Phone (8 digits)"
        pattern="[0-9]{8}"
        required>

    <input
        type="password"
        name="password"
        placeholder="Password"
        required>

    <select name="gender" required>
        <option value="">Choose gender</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select>

    <button type="submit" name="submit">
        Add User
    </button>

</form>

<h2>Visi lietotāji</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Lastname</th>
        <th>Email</th>
        <th>Age</th>
        <th>Date Of Birth</th>
        <th>Phone</th>
        <th>Gender</th>
    </tr>

    <?php

    $sql = "SELECT * FROM userss";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){

        while($row = mysqli_fetch_assoc($result)){

            echo "
            <tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['lastname']}</td>
                <td>{$row['email']}</td>
                <td>{$row['age']}</td>
                <td>{$row['dateofbirth']}</td>
                <td>{$row['phone']}</td>
                <td>{$row['gender']}</td>
            </tr>
            ";
        }

    } else {

        echo "
        <tr>
            <td colspan='8'>Nav pievienotu lietotāju</td>
        </tr>
        ";
    }

    ?>
</table>

</body>
</html>