<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer intervention</title>
</head>
<body>
    <?php
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=tp1","root","");
        } catch (PDOException $e) {
            echo $e->getMessage();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idCaserne = $_POST['idCaserne'];
            $idIntervention = $_POST['idIntervention'];

            $ins = $pdo->prepare("delete from Interventions where IdIntervention=?");
            $ins->execute(array(
                $idIntervention
            ));
        }
        
        header("Location: indexIntervention.php?id=$idCaserne");
        exit;
    ?>
</body>
</html>