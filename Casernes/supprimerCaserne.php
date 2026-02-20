<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer Caserne</title>
</head>
<body>
    <?php
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=tp1","root","");
        } catch (PDOException $e) {
            echo $e->getMessage();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];

            $ins = $pdo->prepare("delete from Casernes where IdCaserne=?");
            $ins->execute(array(
                $id
            ));
        }
        
        header("Location: ../index.php");
        exit;
    ?>
</body>
</html>