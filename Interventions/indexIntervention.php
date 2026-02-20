<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Afficher Interventions</title>

    <style>

/* ===== Thème Caserne de Pompier ===== */

body {
    margin: 0;
    padding: 20px;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg, #6e0000, #b30000);
    color: white;
}

/* ===== Tableau ===== */

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 40px;
    background-color: #111;
    border: 3px solid #ff1a1a;
    box-shadow: 0 0 20px rgba(0,0,0,0.8);
}

th {
    background-color: #990000;
    padding: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #333;
}

tr:hover {
    background-color: #1a1a1a;
}

/* ===== Boutons ===== */

button {
    padding: 6px 12px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

/* Modifier */
form[action*="formModifier"] button {
    background-color: #cc0000;
    color: white;
}

form[action*="formModifier"] button:hover {
    background-color: #ff1a1a;
    transform: scale(1.05);
}

/* Supprimer */
form[action*="supprimer"] button {
    background-color: #222;
    color: white;
    border: 1px solid #ff1a1a;
}

form[action*="supprimer"] button:hover {
    background-color: #ff1a1a;
}

/* Vider la liste */
form[action*="vider"] button {
    background-color: black;
    color: white;
    border: 2px solid #ff1a1a;
}

form[action*="vider"] button:hover {
    background-color: #ff1a1a;
}

/* ===== Formulaire Ajouter ===== */

form[action*="ajouter"] {
    background-color: #111;
    padding: 25px;
    border-radius: 12px;
    width: 500px;
    border: 3px solid #ff1a1a;
    animation: urgence 2.5s infinite;
}

label {
    font-weight: bold;
    color: #ffcccc;
}

input, select {
    width: 100%;
    padding: 6px;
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

/* Bouton retour */
button:not([type="submit"]) {
    margin-top: 20px;
    padding: 10px 20px;
    border: 2px solid white;
    background: transparent;
    color: white;
    border-radius: 8px;
}

button:not([type="submit"]):hover {
    background-color: white;
    color: #6e0000;
}

/* Animation effet gyrophare subtil */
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

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $id = $_GET['id'];

            $ins = $pdo->prepare("select * from Interventions i join TypeIntervention t on i.IdTypeIntervention = t.IdTypeIntervention where IdCaserne=? order by IdIntervention");
            $ins->setFetchMode(PDO::FETCH_ASSOC);
            $ins->execute([$id]);
            $tab = $ins->fetchAll();

            $stmt = $pdo->prepare("select * from TypeIntervention");
            $stmt->execute();
            $types = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        echo "<table>
            <tr>
                <th>Adresse</th>
                <th>Date</th>
                <th>Type d'intervention</th>";

                //Bouton vider la liste
                if(!empty($tab)){
                    echo "<th><form action='viderListeIntervention.php' method='POST'>
                        <input type='hidden' name='idCaserne' value='".htmlspecialchars($id)."'>
                        <button type='button' onclick='if(confirm(\"Êtes-vous sûr de vouloir supprimer la liste de cette caserne ?\")){this.form.submit();}'>Vider la liste</button>
                    </form></th>";
                }
            echo "</tr>";

            foreach ($tab as $value) {
                //Afficher la liste des interventions
                echo "<tr>
                    <td>".$value['Adresse']."</td>
                    <td>".$value['DateTime']."</td>
                    <td>".$value['Description']."</td>";
                    
                    //Bouton modifier intervention
                    echo "<td><form action='formModifierIntervention.php' method='POST'>
                        <input type='hidden' name='idCaserne' value='".htmlspecialchars($value['IdCaserne'])."' />
                        <input type='hidden' name='idIntervention' value='".htmlspecialchars($value['IdIntervention'])."' />
                        <input type='hidden' name='adresse' value='".htmlspecialchars($value['Adresse'])."' />
                        <input type='hidden' name='date' value='".htmlspecialchars($value['DateTime'])."' />
                        <input type='hidden' name='idTypeIntervention' value='".htmlspecialchars($value['IdTypeIntervention'])."' />
                        <button type='submit' method='POST'>Modifier</button>
                    </form></td>";

                    //Bouton supprimer intervention
                    echo "<td><form action='supprimerIntervention.php' method='POST'>
                        <input type='hidden' name='idCaserne' value='".htmlspecialchars($value['IdCaserne'])."'>
                        <input type='hidden' name='idIntervention' value='".htmlspecialchars($value['IdIntervention'])."' />
                        <button type='submit' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer cette intervention ?\");'>Supprimer</button>
                    </form></td>
                </tr>";
            }
        echo "</table>";

        //Ajouter une intervention
        echo "<form action='ajouterIntervention.php' method='POST'>
            <input type='hidden' value='$id' name='idCaserne' />
            <table>
                <tr>
                    <td><label>Adresse</label></td>
                    <td><input type='text' name='adresse' required></td>
                </tr>
                <tr>
                    <td><label>Date</label></td>
                    <td><input type='datetime-local' name='date' required></td>
                </tr>
                <tr>
                    <td><label>Type d'intervention</label></td>
                    <td><select name='typeIntervention' required>";

                        //Afficher les types d'interventions dans le select
                        foreach ($types as $value) {
                            echo "<option value=\"" . $value['IdTypeIntervention'] . "\">" . $value['Description'] . "</option>";
                        }
                    echo "</select></td>
                </tr>
                <tr>
                    <td><button type='submit'>Créer</button></td>
                </tr>
            </table>
        </form>
        <button onclick=\"window.location.href='../index.php';\">Retour</button>";
    ?>
</body>
</html>