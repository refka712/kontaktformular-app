<?php
include 'config.php';

$sql = "SELECT * FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Liste der Nachrichten</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Alle gespeicherten Nachrichten</h1>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Nachricht</th>
            <th>Aktion</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['name']."</td>";
                echo "<td>".$row['email']."</td>";
                echo "<td>".$row['message']."</td>";
                echo "<td><a href='supprimer.php?id=".$row['id']."' onclick=\"return confirm('Wirklich löschen?')\">Löschen</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>Keine Nachrichten gefunden</td></tr>";
        }

        mysqli_close($conn);
        ?>
    </table>

    <br>
    <a href="index.html">Zurück zum Formular</a>
</body>
</html>
