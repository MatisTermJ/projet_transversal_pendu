Projet d'Antonin, Abdelaziz et Matis



Le pendu

Après avoir choisi les thèmes sur la page précédente, on doit maintenant choisir la difficulté qu'aura le mot. En cliquant sur le bouton on utilise la fonction qui permet de définir la difficulté de la partie et on supprime tout résidu de mot avec une autre fonction. Une fois la difficulté et le thème du mot choisis, on importe tous les mots de la base ayant cette difficulté et ce thème. On en fait une liste dans laquelle on tire un index aléatoire, qui sera le mot de la partie. On initialise également, s'il n'existe pas, le compteur d'essais restants et le nombre de lettres à révéler en fonction de la difficulté. On définit deux variables « previous_ » en cas de changement de difficulté ou de thème.

Ensuite, la partie débute : on réinitialise toutes les variables de jeu pour effacer toute trace de jeu indésirable, que l'on fasse « New word » ou que l'on change simplement de thème et/ou de difficulté. On révèle ensuite la ou les lettres de début de jeu, que l'on met dans le tableau des lettres trouvées.

Une fois la partie lancée et le mot choisi, on récupère depuis la base de données son id et sa valeur de points afin de faire l'export en fin de jeu.

Ensuite, deux possibilités s'offrent à nous. La première est de tester une lettre. On vérifie bien que la chaîne de caractères donnée est de longueur un. Si la lettre se trouve dans la liste des lettres contenues dans le mot, alors on la révèle, on la passe en vert et on l'ajoute aux lettres trouvées et aux essais. Mais si la lettre n'est pas dans le mot, alors on la met en rouge, on l'enregistre dans les essais et on enlève un essai. L'autre possibilité, c'est de tester un mot. Si le mot correspond au mot caché, alors on met l'essai en vert, on initialise la variable de victoire et on ajoute un bonus de points. Dans le cas contraire, l'essai passe en rouge et l'on perd 2 essais, qui s'arrondissent à 0 s'il ne nous en restait plus qu'un seul.

Ensuite, on affiche sur la page le résultat de nos tests. On affiche d'abord les cœurs, qui représentent le nombre d'essais restants, puis le mot avec des « _ » pour les lettres non trouvées, les lettres de l'alphabet, testées ou non (vert-gris-rouge), nos essais, et le mot si l'on est admin, pour faire des tests. On affiche ensuite un message de défaite si le nombre d'essais tombe à 0 (une fonction check est appelée à chaque fin de tour pour vérifier si le nombre d'essais restants passe en dessous de 0), ou un message de victoire si l'on a trouvé le mot en testant chaque lettre ou en le devinant.

Quel que soit le résultat de la partie, les boutons pour tester un mot ou une lettre deviennent inaccessibles jusqu'à ce qu'on redémarre une partie.

Les données sont envoyées dans la base de données afin d'être réutilisées dans le tableau de score





----------Explication du fichier Fonctions----------------
Nous expliquerons dans cette partie chaque fonctions de la page functions.php. Pour que ce soit plus clair pour tous, nous n'allons pas prendre les functions dans l'ordre de la page functions, mais nous allons prendre les fonctions par pages. C'est a dire, toute les functions utilisé sur index.php, puis choix_theme.php etc.

Introduction : 
Le fichier functions(nous l'appelerons ainsi car il s'appelle "functions.php", c'est a dire fonctions mais en anglais.) sert a séparer le contenu visuel stocké dans les pages de la partie fonctionnelles. 
Par exemples, dans le fichier Connexion.php(nous ne rentrerons pas trop en détails ici, nous le ferons dans la partie dédier au code même de la page.) nous avons d'abord la fonctions "connexion($dbh)" qui est appelé(ici avec un attribut), puis tout le contenu de la page, donc ici les boutons et les parties texte. 
Pour que les données rentré dans les parties texte sois bien inséré dans notre base de données, il nous faut tout un code qui execute une série d'action permettant l'implémentation. Ici ce sera donc notre function "connexion($dbh)" qui aura tout le code éxécutif et tout ce code éxécutif, sera mit dans notre page functions.php.

Comment s'articule une fonction en php. Nous prenons l'exemple de la fonction "connect_btn()" Tout d'abord on met le mots clès "function" qui permet de dire que nous allons créer une fonctions. ensuite le nom de notre fonctions(c'est a dire ce qu'on appeleras par la suite dans nos différentes pages pour que la fonctions s'éxécute au bonne endroit) ici donc le nom de notre fonction est "connect_btn". Nous aurions pu mettre n'importe quel nom, mais dans ce cas notre nom de fonctions évoque ce qu'elle est censé faire. Le nom de fonctions est suivie par "()" c'est ici que nous mettrons nos variables inscrite dedans avec "$". C'est variable seront iné a nos fonctions, nous avons donc besoin de les appeler ici pour que le code puisse, s'il en a besoin, récuperer notre variable. 
Pour finir des "{}" sont mis pour entourer ce que la functions dois faire quand elle sera appelé.


Iere partie/Functions pour la première page de notre site, c'est a dire "index.php":
La page "index.php" a pour functions, la liste suivantes:
    connect_btn();
    register_btn();
    deconnect_btn();
    $games = game_list($dbh);
    $user = hello_user(  $dbh);
    game($games);
    choix_de_jeu($games);  
    $show_form = new_game_btn_show(); 

Maintenant, nous allons décortiquer chaque functions pour dire a quoi elle sert, et ce que le code nous dit d'elle. Il faut donc pour la suite repasser sur le fichier functions.php.

La première function est "connect_btn()". Elle va comme sont nom l'indique servir comme bouton, pour que si on clique sur tel bouton, tel action se produit.
Donc après les "{}" le code de notre fonctions nous dit "
if(isset($_POST['connect'])){
    header('Location: Connexion.php');
}".
Cette partie de code peut être expliquer par :
If veut dire si, donc nous mettons une conditions. Le mot clef "isset" sert a vérifier uen variable, si la variable est vrai alors isset retourne "TRUE"(vrai) et si la variable est fausse isset retourne "FALSE"(faux). 
Ici après le isset, nous avons "$_POST" qui est une méthode de nous boutons. Si le boutons est en POST alors quand un utilisateur cliqueras dessu le bouton renverra les données demander, si la méthode est en "$_GET" alors le bouton ira récuper une information. 
Puis ['connect'] est le nom du bouton assigné.  Puis le header('Location: Connexion.php'); sert a tout simplement dire, que si le bouton est cliqué, alors il enverras l'utilisateur sur la page Connexion.php.
Récapitulatif:
Si le bouton connect est cliqué(vérification avec isset), alors on envoie l'utilisateur sur la page Connexions.php.

La deuxième et la troisième fonctions font la même chose, mais avec des redirections différentes, car le bouton register ne dois pas emmener sur la page de connexion.

La 4eme fonctions de la page index est sans doute plus difficile a comprendre, bien qu'après ça, beaucoup de nos différente functions vont ressembler a celle-ci.

Donc function game_list(PDO $dbh) a des paramètres. Nous pouvons voir que $dbh est dans la fonctions en elle même. Cette fonctions sert a récupèrer les informations des jeux présent dans notre base de données, pour pouvoir par la suite les renseigner en php a l'utilisateur.
Le mot clef PDO sert a initié le type de la fonctions que nous voulons que $dbh sois un élément PDO(PHP Data Objects), c'est a dire un objet php qui communique avec une base de donnée(en l'occurence ici, notre base de données SQL). Le paramètre $dbh permet donc a notre functions de bien appeler cette variable. Il faut savoir que la mémoire d'une functions se situe au niveaux locale, c'est a dire elle prend uniquement ce qu'on lui donne, elle ne va pas chercher par elle même les informations. Mettre le paramètre $dbh permet donc a notre functions de bien aller chercher cette variable initié dans un autre fichier.(Même si ce n'est pas dans functions, il est important de rappeler que le $dbh est initié dans notre fichier config.php. C'est donc la bas que notre function va chercher la variable $dbh)
Dans la suite de cette function, la variable $query est initié avec comme valeur "$dbh-prepare("...")". Donc ici il est dis que la variable $query sera notre $dbh(inité dans config.php) et que $dbh va preparer le code a l'intèrieur des "". Ici c'est du langage sql.
"SELECT name, description, page_link, id_games, image_link FROM list_of_game" Voici le code sql. Que veut-il dire ?
Le debut de code sert a sélèctionner les colonnes de la table choisi. Donc Nous voulons avoir les infos de notre table, et nous voulons comme information le nom(name), la description(description), le lien de la page(page_link), l'id du jeu(id_game) et le lien de l'image(image_link). Donc nous voulons toute ces colones de la table list_of_game, avec le FROM(traduction => venir de) suivis du nom de notre table.
La suite de la fonction est "$query->execute();", qui n'est pas bien compliqué a comprendre, execute() permet d'executer le code sql préparer. Et pour finir avec cette fonction, nous retournons(return), c'est a dire nous renvoyons nos données, "fetchall" sert donc a prendre en compte toute les données du tableau et "PDO::FETCH_ASSOC" nous permet de dire que nous voulons que chaque case du tableau est une valeur, et que nous ne voulons pas d'un tableau comme valeur mais bien de chaqu'une des cases du tableau.

Récapitulatif :
On prend notre variable $dbh qu'on récupère dans config.php sur les autres pages, on prépare la variable avec un code en sql qui prend les collones que nous avons choisi avec leur information depuis une table choisie. On execute le code puis nous retournons les valeurs.

 Pour la function hello_user($dbh), elle sert a savoir si un utilisateur est admin ou non. Elle prend le pseudo du joueur, puis dans index elle permet d'afficher les boutons admin, nous avons des nouveauté. Tout d'abord avant le "isset" nous avons un "!". Le point d'exclamation permet faire l'inverse du code. Par exemple ici le code pourrais se traduire par "Si il n'y a pas de pseudo alors retourner faux". Le "!" est la négations. La suite qui est une nouveauté encore est "$_SESSION['']".
 "$_SESSION" permet de garder en mémoire une données, ici le pseudo. Nous voulons que, si un utilisateur est connecter, alors nous récupérons sont pseudo pour pouvoir l'afficher a certain endroits. Le $_SESSION sera réutiliser énormément, pour garder en mémoire certaine action de l'utilisateur, le choix de difficulté, le pseudo, certain jeux.
 Nous allons maintenant directement a la ligne $query de la fonction hello_user. Dans le code SQL, nous pouvons voir un nouveau mot clef "WHERE". Ce mot clef sert a chercher une information précise, par exemple un "WHERE pseudo = Tanoxy" ira chercher dans la table uniquement les utilisateurs qui on pour pseudo Tanoxy. Ici pseudo est égal a "?". C'est a dire qu'on va chercher dans tout les pseudo. 
 Quand il y a un "WHERE ... = ?" nous devons mettre dans le "execute()" un donné, pour faire la recherche. Ici Nous pouvons voir que pour le pseudo, le execute() executera un [$_SESSION['pseudo']], c'est a dire que les informations du compte qui seront pris dans la table seront pris pour le pseudo enregistrer en mémoire dans la page. 
 Par exemple, si vous vous êtes connecter avec le pseudo "Titouan", alors il prendra les infos de votre compte Titouan, et regardera si vous êtes admin ou non.

 récapitulatif :
 Ce code prend en compte que si il n'y a pas de pseudo enregistrer dans la mémoire de la page, on retourne faux. Ensuite, il prend dans une table le nom du joueur, et regarde dans cette table si le nom pris en mémoire de la page est bien dans notre base de données. Si oui, on regarde si il est admin ou non.

 A présent les explications serons moindre, car il s'agit d'un code qui ressemble beaucoup au code précédents. A chaque nouveauté nous ferons un arrêt dessu pour expliquer, mais le reste du code ne sera plus expliquer, juste a quoi sert cette fonction.

 La fonctions game sert ici 
