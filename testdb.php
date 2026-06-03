<?php
try {
    $dbh = new PDO(
        "mysql:host=localhost;dbname=studentmsdb",
        "root",
        "root1234"
    );
    echo "Connected Successfully";
}
catch(PDOException $e)
{
    echo "Error: " . $e->getMessage();
}
?>