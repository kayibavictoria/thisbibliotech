<?php
$mysqlClient = new PDO(
    'mysql:host=localhost;dbname=bibliotech;charset=utf8',
    'root',
    ''
);
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <title>Ma page web</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100 ">
        <h1>Bonjour et bienvenue sur Bibliotech</h1>
        <p>Ici tu peux répertorier tes livres, les inventorier et suivre leur état, prêtés ou pas prêtés.</p>
        <p>Aujourd'hui nous sommes le <?php echo date('d/m/Y h:i:s'); ?>.</p>
       

        <?php
try {
    // On se connecte à MySQL
    $mysqlClient = new PDO('mysql:host=localhost;dbname=bibliotech;charset=utf8', 'root', '');
} catch (Exception $e) {
    // En cas d'erreur, on affiche un message et on arrête tout
    die('Erreur : ' . $e->getMessage());
}
// Si tout va bien, on peut continuer

// On récupère tout le contenu de la table books
$sqlQuery = 'SELECT * FROM books';
$booksStatement = $mysqlClient->prepare($sqlQuery);
$booksStatement->execute();
$books = $booksStatement->fetchAll();

// On affiche chaque livre(auteur) l'un après l'autre
foreach ($books as $book) {
?>
    <p><?php echo $book['author']; ?></p>
<?php
}
?>

<!-- le test a marché, maintenant ... 
enregistrons un nouveau livre à l'aide d'un formulaire 

En gros, l'écriture des formulaires avec les posts, pour enregistrer un nouveau livre, puis afficher tout le catalogue des livres après.
--> 



    <div>

        <div>
            <p>Enregistre un nouveau livre dans ta base de données.</p>
        </div>
        <form bindsubmit="">
            <label for="title" >Nom du livre</label>
            <input type="text">
            <label for="author">Auteur</label>
            <input type="text">
            <label for="editor">Editeur</label>
            <input type="text">
            <label for="state">Etat</label>
            <input type="text">
        </form>
    </div>
    <? php require_once(__DIR__.'/footer.php')?>
    </body>
</html>
