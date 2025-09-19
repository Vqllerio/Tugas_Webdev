<?php include "connect.php"; ?>

<?php

    if(isset($_GET['IDplayer'])) {
        $IDplayer = $_GET['IDplayer'];
    }

   $query = "DELETE FROM players WHERE IDplayer = '$IDplayer'";

   $result = mysqli_query($conn, $query);
   if(!$result) {
        die("Query failed: " . mysqli_error($conn));
   } 
   
   else 

    {
          header("location: connect2.php?delete_msg=Succesfully deleted");
   }


?>