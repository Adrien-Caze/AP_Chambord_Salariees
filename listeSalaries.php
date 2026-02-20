<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="styles.css">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">
        <a class="navbar-brand" href="#">Navbar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Link</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Dropdown
              </a>
              <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="connexion.php">connexion</a></li>
                <li><a class="dropdown-item" href="#">Another action</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#">Something else here</a></li>
              </ul>
            </li>
            <li class="nav-item">
              <a class="nav-link disabled">Disabled</a>
            </li>
          </ul>
          <form class="d-flex" role="search">
            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
            <button class="btn btn-outline-success" type="submit">Search</button>
          </form>
        </div>
      </div>
    </nav>

<?php
  

  $servername = 'localhost';
    $username = 'sio';
    $password = 'sio';
    $dbname = "chambord";
            
     //On essaie de se connecter
      try{
          $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
          //On définit le mode d'erreur de PDO sur Exception
          $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
           
      }
            
        /*On capture les exceptions si une exception est lancée et on affiche
        *les informations relatives à celle-ci*/
        catch(PDOException $e){
            echo "Erreur : " . $e->getMessage();
        }

         try { 
            /*Sélectionne toutes les valeurs dans la table salaries*/
            $sql = "SELECT * FROM salaries";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
    
            /*Retourne un tableau associatif pour chaque entrée de notre table
            *avec le nom des colonnes sélectionnées en clefs*/
            $lesSalaries = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
                    
        catch(PDOException $e){
            echo "Erreur : " . $e->getMessage();
        }
?>
<div class="container my-5">
<a href="creation_salarie.html"
           class="btn btn-success float-end" >
          + Ajouter salarié
        </a>
<table class="table table-hover">
<th>id</th>
<th>nom</th>
<th>prenom</th>
<th>date-naissance</th>
<th>date-embauche</th>
<th>salaire</th>
<th>service</th>
<th>update</th>
<th>delete</th>

<?php foreach ($lesSalaries as $leSalarie): ?>
<tr>
<td><?= htmlspecialchars( $leSalarie['id']); ?></td>
<td><?= htmlspecialchars( $leSalarie['nom']); ?></td>
<td><?= htmlspecialchars($leSalarie['prenom']); ?></td>
<td><?= htmlspecialchars( $leSalarie['date_naissance']); ?></td>
<td><?= htmlspecialchars( $leSalarie['date_embauche']); ?></td>
<td><?= htmlspecialchars( $leSalarie['salaire']); ?></td>
<td><?= htmlspecialchars( $leSalarie['service']); ?></td>
<td>
    <button type="button" class="btn btn-primary btn-sm mb-2"><i class="bi bi-pen"></i> 
      <a href="updateForm.php?id=<?= $leSalarie['id']; ?>"
          class="btn btn-primary" >
          Update
      </a>
    </button>
</td>

    <td>
        <button type="button" class="btn btn-danger btn-sm mb-2"><i class="bi bi-trash"></i> 
        <a href="deleteSalaries.php?id=<?= $leSalarie['id']; ?>"
           class="btn btn-danger" 
           onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce contact ?');">
            Supprimer
        </a>
      </button>
    </td>
</tr>
<?php endforeach; ?>
</table>
</div>

    <div class="container my-5">
      <p>Copyright &copy; Mon application 2026</p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="main.js"></script>
  </body>
</html>