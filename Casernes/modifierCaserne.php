<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier caserne</title>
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
            $nom = $_POST['nom'];
            $adresse = $_POST['adresse'];
            $ville = $_POST['ville'];
            $province = $_POST['province'];
            $codePostal = $_POST['codePostal'];
            $telephone = $_POST['telephone'];

            $ins = $pdo->prepare("update Casernes set Nom=?, Adresse=?, Ville=?, Province=?, CodePostal=?, Telephone=? where IdCaserne=?");
            $ins->execute(array(
                $nom,
                $adresse,
                $ville,
                $province,
                $codePostal,
                $telephone,
                $id
            ));
        }
        header("Location: ../index.php");
        exit;
    ?>
</body>
</html>