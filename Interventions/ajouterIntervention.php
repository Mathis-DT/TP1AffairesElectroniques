<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter intervention</title>
</head>
<body>
    <?php
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=tp1","root","");
        } catch (PDOException $e) {
            echo $e->getMessage();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['idCaserne'];
            $adresse = $_POST['adresse'];
            $date = $_POST['date'];
            $typeIntervention = $_POST['typeIntervention'];

            $ins = $pdo->prepare("insert into Interventions (Adresse,DateTime,IdTypeIntervention,IdCaserne) values(?,?,?,?)");
            $ins->execute(array(
                $adresse,
                $date,
                $typeIntervention,
                $id,
            ));
        }
        header("Location: indexIntervention.php?id=$id");
        exit;
    ?>
</body>
</html>