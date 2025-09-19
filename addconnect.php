<?php
include "connect.php";

if (isset($_POST["Submit"])) {   // match button name
    $IDplayer = $_POST["IDplayer"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $profile  = $_POST["profile"];

    $sql = "INSERT INTO players (IDplayer, username, password, profile)
            VALUES ('$IDplayer','$username','$password','$profile')";

    if (mysqli_query($conn, $sql)) {
        $last_id = mysqli_insert_id($conn); // get the new auto increment id
        echo "Data berhasil disimpan dengan ID: $last_id <a href='connect2.php'>Lihat Data</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Player</title>
</head>

<body>
    <h2>Tambah Player</h2>

    <form method="POST">
        IDplayer : <input type="text" name="IDplayer" required><br><br>
        username : <input type="text" name="username" required><br><br>
        password : <input type="text" name="password" required><br><br>
        profile : <input type="text" name="profile" required><br><br>
        <button type="submit" name="Submit">Simpan</button>
    </form>
</body>

</html>