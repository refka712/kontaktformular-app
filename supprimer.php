<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); 

    $sql = "DELETE FROM users WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        echo "Nachricht gelöscht.<br>";
    } else {
        echo "Fehler: " . mysqli_error($conn);
    }
} else {
    echo "Keine ID angegeben.";
}

mysqli_close($conn);

echo "<a href='liste.php'>Zurück zur Liste</a>";
?>
