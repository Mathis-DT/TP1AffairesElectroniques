<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire modifier intervention</title>

    <style>

/* ===== Thème Caserne de Pompier ===== */

body {
    margin: 0;
    padding: 0;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg, #6e0000, #b30000);
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Carte principale */
form {
    background-color: #111;
    padding: 30px;
    border-radius: 12px;
    border: 3px solid #ff1a1a;
    width: 450px;
    box-shadow: 0 0 25px rgba(0,0,0,0.8);
    animation: urgence 2.5s infinite;
}

table {
    width: 100%;
}

td {
    padding: 10px;
}

/* Labels */
label {
    font-weight: bold;
    color: #ffcccc;
}

/* Inputs */
input, select {
    width: 100%;
    padding: 8px;
    border-radius: 6px;
    border: 2px solid #990000;
    background-color: #1a1a1a;
    color: white;
    transition: 0.3s;
}

input:focus, select:focus {
    outline: none;
    border-color: #ff3333;
    box-shadow: 0 0 8px #ff1a1a;
}

/* Bouton Modifier */
button[type="submit"] {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 8px;
    background-color: #cc0000;
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
    text-transform: uppercase;
}

button[type="submit"]:hover {
    background-color: #ff1a1a;
    transform: scale(1.05);
}

/* Bouton Annuler */
button:not([type="submit"]) {
    margin-top: 20px;
    padding: 10px 20px;
    border: 2px solid white;
    background: transparent;
    color: white;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

button:not([type="submit"]):hover {
    background-color: white;
    color: #6e0000;
}

/* Animation effet gyrophare */
@keyframes urgence {
    0% { box-shadow: 0 0 5px #ff0000; }
    50% { box-shadow: 0 0 20px #ff3333; }
    100% { box-shadow: 0 0 5px #ff0000; }
}

    </style>
</head>
<body>
    <?php
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=tp1","root","");
        } catch (PDOException $e) {
            echo $e->getMessage();
        }

        $stmt = $pdo->prepare("select * from TypeIntervention");
        $stmt->execute();
        $types = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idCaserne = $_POST['idCaserne'];
            $idIntervention = $_POST['idIntervention'];
            $adresse = $_POST['adresse'];
            $date = $_POST['date'];
            $idTypeIntervention = $_POST['idTypeIntervention'];
        }

        echo "<form action='modifierIntervention.php' method='POST'>
            <input type='hidden' name='idCaserne' value='$idCaserne'>
            <input type='hidden' name='idIntervention' value='$idIntervention'>
            <table>
                <tr>
                    <td><label>Adresse</label></td>
                    <td><input type='text' name='adresse' value='$adresse' required></td>
                </tr>
                <tr>
                    <td><label>Date</label></td>
                    <td><input type='datetime-local' name='date' value='$date' required></td>
                </tr>
                <tr>
                    <td><label>Type d'intervention</label></td>
                    <td><select name='typeIntervention' required>";

                    //Afficher les interventions dans le select
                    $selected = "";
                    foreach ($types as $value) {
                        if($value['IdTypeIntervention'] == $idTypeIntervention)
                            $selected = "selected";
                        echo "<option $selected value=\"" . $value['IdTypeIntervention'] . "\">" . $value['Description'] . "</option>";
                        $selected = "";
                    }
                    echo "</select></td>
                </tr>
                <tr>
                    <td><button type='submit'>Modifier</button></td>
                </tr>
            </table>
        </form>
        <button onclick=\"window.location.href='indexIntervention.php?id=$idCaserne';\">Annuler</button>";
    ?>
</body>
</html>