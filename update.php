<?php include "connect.php"; ?>


<?php
    // accept id from GET (initial link) or from POST (form submission)
    if (isset($_GET['IDplayer'])) {
        $IDplayer = intval($_GET['IDplayer']);
    } elseif (isset($_GET['IDplayer_new'])) {
        $IDplayer = intval($_GET['IDplayer_new']);
    } elseif (isset($_POST['IDplayer'])) {
        $IDplayer = intval($_POST['IDplayer']);
    } else {
        die('ID not specified');
    }

        $querty = "SELECT * FROM players WHERE IDplayer = $IDplayer";
        $result = mysqli_query($conn, $querty);

        if(!$result) {
            die("Query Error: " . mysqli_error($conn));
        }

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
        } else {
            die('Record not found'); 
        }



                
?>
<?php
    if(isset($_POST['update'])) {
        $IDplayer = $_POST["IDplayer"];
        $username = $_POST["username"];
        $password = $_POST["password"];
        $profile = $_POST["profile"];

        $query = "UPDATE pengguna SET 
                IDplayer = '$IDplayer',
                username = '$username',
                password = '$password',
                profile = '$profile'
                WHERE IDplayer = '$IDplayer'";

        $result = mysqli_query($conn, $query);

        if(!$result) {
            die("Query Error: " . mysqli_error($conn));
        }
        else{
            header("location: connect2.php?update_msg=Succesfully updated");
        }
    }

?>


<form action="update.php?id_new=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    IDplayer : <input type="text" name="IDplayer" value="<?php echo $row["IDplayer"] ?>" required><br><br>
    username : <input type="text" name="username" value="<?php echo $row["username"] ?>" required><br><br>
    password : <input type="text" name="password" value="<?php echo $row["password"] ?>" required><br><br>
    profile : <input type="text" name="profile" value="<?php echo $row["profile"] ?>" required><br><br>
    <button type="submit" name="update" value="UPDATE">Simpan</button>
</form>