<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Intervention</title>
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
            $adresse = $_POST['adresse'];
            $date = $_POST['date'];
            $typeIntervention = $_POST['typeIntervention'];

            $ins = $pdo->prepare("update Interventions set Adresse=?, DateTime=?, IdTypeIntervention=? where IdCaserne=? and IdIntervention=?");
            $ins->execute(array(
                $adresse,
                $date,
                $typeIntervention,
                $idCaserne,
                $idIntervention
            ));
        }
        header("Location: indexIntervention.php?id=$idCaserne");
        exit;
    ?>
</body>
</html>