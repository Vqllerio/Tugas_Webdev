<?php 
include "connect.php";

$sql = "SELECT * FROM players";
$result = mysqli_query($conn, $sql);

$players = [];
if ($result) {
    $players = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Player List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</head>

<body class="container mt-4">
    <h1>Player List</h1>
    <a href="addconnect.php" class="btn btn-primary mb-3">Tambah Data</a>

    <?php if (count($players) > 0): ?>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>IDplayer</th>
                <th>Username</th>
                <th>Password</th>
                <th>Profile</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($players as $row): ?>
            <tr>
                <td><?php echo $row["IDplayer"]; ?></td>
                <td><?php echo $row["username"]; ?></td>
                <td><?php echo $row["password"]; ?></td>
                <td><?php echo $row["profile"]; ?></td>
                <td>
                    <a href="update.php?IDplayer=<?php echo $row["IDplayer"]; ?>"
                        class="btn btn-sm btn-warning">Edit</a>
                    <a href="delete.php?IDplayer=<?php echo $row["IDplayer"]; ?>" class="btn btn-sm btn-danger"
                        onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p>No players found.</p>
    <?php endif; ?>
</body>

</html>