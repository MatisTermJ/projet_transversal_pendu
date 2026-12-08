Projet d'Antonin, Abdelaziz et Matis



Le pendu

Après avoir choisi les thèmes sur la page précédente, on doit maintenant choisir la difficulté qu'aura le mot. En cliquant sur le bouton on utilise la fonction qui permet de définir la difficulté de la partie et on supprime tout résidu de mot avec une autre fonction. Une fois la difficulté et le thème du mot choisis, on importe tous les mots de la base ayant cette difficulté et ce thème. On en fait une liste dans laquelle on tire un index aléatoire, qui sera le mot de la partie. On initialise également, s'il n'existe pas, le compteur d'essais restants et le nombre de lettres à révéler en fonction de la difficulté. On définit deux variables « previous_ » en cas de changement de difficulté ou de thème.

Ensuite, la partie débute : on réinitialise toutes les variables de jeu pour effacer toute trace de jeu indésirable, que l'on fasse « New word » ou que l'on change simplement de thème et/ou de difficulté. On révèle ensuite la ou les lettres de début de jeu, que l'on met dans le tableau des lettres trouvées.

Une fois la partie lancée et le mot choisi, on récupère depuis la base de données son id et sa valeur de points afin de faire l'export en fin de jeu.

Ensuite, deux possibilités s'offrent à nous. La première est de tester une lettre. On vérifie bien que la chaîne de caractères donnée est de longueur un. Si la lettre se trouve dans la liste des lettres contenues dans le mot, alors on la révèle, on la passe en vert et on l'ajoute aux lettres trouvées et aux essais. Mais si la lettre n'est pas dans le mot, alors on la met en rouge, on l'enregistre dans les essais et on enlève un essai. L'autre possibilité, c'est de tester un mot. Si le mot correspond au mot caché, alors on met l'essai en vert, on initialise la variable de victoire et on ajoute un bonus de points. Dans le cas contraire, l'essai passe en rouge et l'on perd 2 essais, qui s'arrondissent à 0 s'il ne nous en restait plus qu'un seul.

Ensuite, on affiche sur la page le résultat de nos tests. On affiche d'abord les cœurs, qui représentent le nombre d'essais restants, puis le mot avec des « _ » pour les lettres non trouvées, les lettres de l'alphabet, testées ou non (vert-gris-rouge), nos essais, et le mot si l'on est admin, pour faire des tests. On affiche ensuite un message de défaite si le nombre d'essais tombe à 0 (une fonction check est appelée à chaque fin de tour pour vérifier si le nombre d'essais restants passe en dessous de 0), ou un message de victoire si l'on a trouvé le mot en testant chaque lettre ou en le devinant.

Quel que soit le résultat de la partie, les boutons pour tester un mot ou une lettre deviennent inaccessibles jusqu'à ce qu'on redémarre une partie.

Les données sont envoyées dans la base de données afin d'être réutilisées dans le tableau de score



Présentation rapide des pages :

Dans le dossier "Pendu" :
- "index.php" est l'accueil : nous y trouvons le catalogue des jeux, les accès aux comptes et le tableau des scores.
- "connexion.php" permet de se connecter, "register.php" de créer un compte et "Deconnexion.php" de quitter sa session.
- "choix_theme_pendu.php" permet de choisir le thème du pendu, et "rule_pendu.php" présente les règles du jeu.
- "pendu.php" permet de choisir une difficulté et de jouer.
- "TableScore.php" affiche les scores selon le thème et la difficulté choisis.
- "new_word_visual_table_for_admin.php" permet à l'administrateur de vérifier les propositions de nouveaux mots.
- "the_legend_of_star_wars.php" est une page de jeu Star Wars encore en développement.

Dans le dossier "Game en développement", "jeu du plus ou moins + niveau/jeu + niveaux.php" propose de deviner un nombre selon le niveau choisi.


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

 La fonctions game sert ici à envoyer l'utilisateur vers la page du jeu qu'il a choisi dans le catalogue. Elle reçoit la liste des jeux dans le paramètre "$games". Avec "isset($_POST['pendu'])", nous vérifions que le bouton du jeu a été cliqué. La boucle "foreach" parcourt ensuite les jeux un par un. Si l'identifiant du jeu parcouru correspond à celui gardé dans "$_SESSION['id_games']", nous utilisons son "page_link" pour construire l'adresse de redirection. "exit" arrête immédiatement le reste du code après cette redirection : la page d'accueil ne continue donc pas à s'afficher.

 Récapitulatif :
 La fonction game($games) retrouve le jeu sélectionné dans la liste et redirige l'utilisateur vers sa page.

 La fonction suivante est "choix_de_jeu($games)". Elle permet de faire défiler les jeux du catalogue avec le bouton fléché. "empty($games)" vérifie que la liste n'est pas vide. Si aucun jeu n'est encore sélectionné, nous enregistrons dans la session l'identifiant du premier jeu. Lorsque le bouton "bouton" est envoyé, l'opération avec le signe "%" fait revenir au premier jeu après le dernier. "(int)" transforme la valeur obtenue en nombre entier.

 Récapitulatif :
 La fonction choix_de_jeu($games) conserve l'identifiant du jeu affiché et permet de passer au suivant, puis de recommencer au début de la liste.

 La fonction "$show_form = new_game_btn_show()" décide si le formulaire d'ajout d'un jeu doit être affiché. Si le bouton "new_game" a été cliqué, elle met la valeur "true" dans "$_SESSION['show_form_new_game']". Si le bouton de confirmation a été cliqué, ou si aucune de ces actions n'a eu lieu, elle met cette valeur à "false". Le mot-clé "elseif" signifie « sinon, si » : la deuxième condition est vérifiée seulement si la première n'est pas vraie. Enfin, "return" renvoie la valeur à la page, qui la range dans "$show_form". Le symbole "??" donne une valeur de remplacement lorsque la valeur de gauche n'existe pas.

 Récapitulatif :
 La fonction new_game_btn_show() mémorise si le formulaire d'ajout d'un jeu doit être ouvert et renvoie cette information à index.php.

 Une dernière fonction est appelée dans index.php uniquement lorsque la personne connectée est administratrice : "liste_of_game($dbh)". Elle se trouve dans le pied de page et récupère les informations saisies dans le formulaire d'ajout d'un jeu. "empty()" vérifie que chaque champ est renseigné. La fonction utilise ensuite une requête SQL "INSERT INTO" pour ajouter le nom, la description et les liens du jeu dans la table "list_of_game". Les points d'interrogation sont remplacés par les valeurs envoyées à "execute()". "htmlspecialchars()" convertit les caractères spéciaux avant de préparer ces valeurs.

 Récapitulatif :
 La fonction liste_of_game($dbh) ajoute un jeu au catalogue lorsque les quatre champs du formulaire sont remplis. Elle est appelée dans la partie réservée à l'administrateur.

 IIème partie/Functions pour la page "choix_theme_pendu.php" :
 La page "choix_theme_pendu.php" utilise les fonctions suivantes :
     theme();
     hello_user($dbh);
     form_for_new_word();
     add_new_word_btn($dbh);

 La fonction "theme()" vérifie quel thème a été choisi. Pour chaque bouton, elle enregistre le nom du thème dans la session puis redirige vers "pendu.php". Le bouton "retour" renvoie vers "index.php". La fonction "hello_user($dbh)" est la même que celle déjà expliquée pour index.php : elle nous permet notamment de savoir si la personne est administratrice et d'afficher le bouton d'ajout de mot.

 La fonction "form_for_new_word()" gère l'ouverture et la fermeture du formulaire d'ajout de mot. Le bouton "table_demand_visual" redirige vers la page qui permet à l'administrateur de vérifier les propositions. Le bouton "new_word_add" ouvre le formulaire en enregistrant "true" dans la session ; le bouton "close_btn" le ferme en enregistrant "false". La page utilise cette valeur pour décider si elle doit afficher les champs du formulaire.

 Récapitulatif :
 La fonction form_for_new_word() ouvre ou ferme le formulaire de proposition et permet d'accéder à la page de vérification des propositions.

 La fonction "add_new_word_btn($dbh)" est appelée lorsque le formulaire est envoyé. Les menus déroulants envoient des valeurs comme "zelda_new_word" ou "hard_new_word". Les instructions "switch" et "case" traduisent ces valeurs en thème et difficulté utilisables par notre base de données. Pour chaque difficulté, nous fixons aussi le nombre de points associé au mot. "trim()" retire les espaces placés au début ou à la fin du mot.

 Si le thème, la difficulté et le mot ont tous été choisis, une première requête "SELECT 1" cherche si ce mot existe déjà pour ce thème. "LIMIT 1" arrête cette recherche dès qu'une correspondance est trouvée et "fetchColumn()" récupère la première valeur de la ligne. Si le mot n'existe pas encore, une requête "INSERT INTO" l'ajoute à la table "words_in_waiting". Il s'agit d'une liste de propositions : le mot n'est pas directement ajouté à la liste des mots du jeu. Si le mot existe, la fonction prépare un message d'erreur dans "$word_error". Cette variable reste toutefois locale à la fonction et n'est pas renvoyée à la page.

 Récapitulatif :
 La fonction add_new_word_btn($dbh) vérifie les choix du formulaire, empêche de proposer deux fois le même mot pour un thème et place les nouvelles propositions en attente de validation.

 IIIème partie/Functions pour la page "pendu.php" :
 La page "pendu.php" utilise plusieurs fonctions pour choisir la difficulté, préparer une partie, traiter les essais et afficher le résultat :
     difficulty();
     new_word();
     select_word($dbh);
     difficulty_img();
     init($dbh);
     new_game($words, $reveal_letter);
     interrogation_bdd(...);
     test_letter($word_decomposition);
     test_word($word_decomposition);
     affichage($word_decomposition, $dbh);
     hello_user($dbh);

 La fonction "difficulty()" enregistre la difficulté choisie (facile, moyenne ou difficile) dans la session. Si le bouton "retour" est envoyé, elle supprime la difficulté et le mot courant avec "unset()", puis renvoie vers la page de choix du thème. La fonction "new_word()" supprime également ces deux valeurs lorsque le bouton "New word" est utilisé ; cela permet à la page de préparer un nouveau mot.

 La fonction "select_word($dbh)" lance une requête pour récupérer des mots et leurs informations. Dans le code actuel, les résultats sont rangés dans une variable locale qui n'est ni renvoyée ni utilisée par la page : la sélection des mots pour la partie est réalisée plus loin par "init($dbh)".

 La fonction "difficulty_img()" affiche les trois boutons de difficulté seulement si un thème est présent dans la session. Elle construit le nom de la classe CSS et le chemin des images à partir de ce thème, puis appelle "img_check($chemin)" pour trouver le bon fichier. Dans "img_check()", "is_file()" vérifie si le fichier existe d'abord avec l'extension ".png", puis avec ".jpg". La fonction renvoie le premier chemin trouvé. Si aucune image n'existe avec ces deux extensions, elle affiche un message.

 Récapitulatif :
 Les fonctions difficulty() et new_word() enregistrent ou réinitialisent les choix de partie. difficulty_img() affiche les boutons et img_check() choisit l'image correspondant au thème et à la difficulté.

 La fonction "init($dbh)" prépare les données de la partie. Si le compteur d'essais n'existe pas, elle le fixe à sept. Elle détermine ensuite combien de lettres seront révélées au début : deux en facile, une en moyenne et aucune en difficile. Les valeurs "previous_difficulty" et "previous_theme" servent à comparer les choix actuels avec les choix précédents. Si le thème ou la difficulté a changé, nous vidons la liste de mots mémorisée pour la recharger.

 La requête de cette fonction sélectionne les mots dont la difficulté et le thème correspondent aux choix enregistrés. La méthode "PDO::FETCH_COLUMN" demande à PDO de ne récupérer que la première colonne du résultat, ici le mot. Nous conservons cette liste dans la session pour pouvoir y piocher un mot.

 Récapitulatif :
 La fonction init($dbh) prépare la liste de mots du thème et de la difficulté sélectionnés et fixe le nombre de lettres révélées et d'essais disponibles.

 La fonction "new_game($words, $reveal_letter)" démarre une nouvelle partie si la liste reçue contient au moins un mot. "random_int()" choisit au hasard un index dans cette liste. "mb_str_split()" découpe le mot en lettres et "mb_strtolower()" le met en minuscules en tenant compte de l'encodage UTF-8. Nous réinitialisons ensuite les lettres trouvées, l'alphabet, les essais, le nombre de vies et les informations de victoire et de points.

 Si des lettres doivent être révélées, une boucle "for" en choisit au hasard. "array_rand()" choisit une position dans le tableau et "array_filter()" retire les occurrences de la lettre déjà choisie, afin de ne pas la révéler deux fois. La fonction anonyme écrite avec "fn" indique à "array_filter()" quel élément conserver. Les lettres révélées sont ajoutées à la session et marquées en vert dans l'alphabet.

 Récapitulatif :
 La fonction new_game() choisit un mot au hasard, remet à zéro les données de la partie et révèle les lettres prévues par la difficulté.

 Avant de traiter les essais, pendu.php appelle "interrogation_bdd()" pour obtenir l'identifiant et les points du mot sélectionné. Cette fonction construit une requête "SELECT" avec les informations demandées dans ses paramètres et renvoie la première ligne trouvée avec "fetch(PDO::FETCH_ASSOC)". La page garde ensuite l'identifiant et les points en mémoire pour enregistrer le résultat de la partie.

 La fonction "test_letter($word_decomposition)" traite une lettre envoyée par le joueur. "trim()" retire les espaces autour de la saisie et la lettre est mise en minuscules. "mb_strlen()" vérifie qu'elle contient exactement un caractère. "in_array()" cherche ensuite cette lettre dans le tableau qui décompose le mot. Le troisième argument "true" demande une comparaison stricte, c'est-à-dire sans conversion automatique des valeurs.

 Si la lettre est dans le mot et n'a pas déjà été trouvée, la fonction l'ajoute aux lettres trouvées et la marque en vert. Si elle n'y est pas, elle est marquée en rouge et un essai est retiré, mais seulement si cette lettre n'avait pas déjà été essayée. Une saisie qui contient autre chose qu'une seule lettre affiche un message d'erreur.

 Récapitulatif :
 La fonction test_letter() vérifie une lettre, révèle ses occurrences lorsqu'elle est correcte et retire une vie lorsqu'elle est incorrecte pour la première fois.

 La fonction "test_word($word_decomposition)" compare le mot proposé avec le mot caché, après avoir supprimé les espaces extérieurs et mis les deux mots en minuscules. Si le joueur a trouvé le mot, "array_unique()" évite de répéter plusieurs fois les mêmes lettres dans le résultat, la victoire est enregistrée et cinq points bonus sont ajoutés. Si le mot est faux, il est marqué en rouge et le joueur perd deux essais. La condition vérifie que ce mot n'a pas déjà été essayé et empêche le compteur de descendre sous zéro.

 Récapitulatif :
 La fonction test_word() valide une bonne réponse et ajoute un bonus, ou retire deux essais pour une mauvaise réponse qui n'a pas déjà été tentée.

 La fonction "affichage($word_decomposition, $dbh)" construit l'affichage de la partie. Elle parcourt les lettres du mot et remplace chaque lettre non trouvée par "_". "implode()" rassemble ensuite ces éléments en une chaîne séparée par des espaces. La fonction affiche aussi l'alphabet avec sa couleur, les essais déjà faits et, si le bouton correspondant a été utilisé, le mot caché.

 Pour afficher les vies, "affichage()" appelle la fonction "coeur()". Celle-ci vérifie le thème et utilise une boucle "for" pour afficher autant d'images de cœurs qu'il reste d'essais. Ensuite, "end_game()" marque la défaite lorsque le nombre d'essais est inférieur ou égal à zéro. Si la session contient un résultat de victoire ou de défaite, la fonction "export_bdd()" enregistre les informations de la partie. Enfin, "affichage()" montre le message de victoire lorsque toutes les lettres sont trouvées, ou le message de défaite lorsqu'il ne reste plus d'essais.

 La fonction "export_bdd()" ajoute une ligne dans la table "games" avec l'identifiant du joueur, celui du mot, la difficulté, le nombre d'essais, le résultat et les points. "NOW()" demande à SQL d'enregistrer la date et l'heure actuelles. La requête est entourée d'un bloc "try/catch" : si PDO rencontre une erreur, le bloc "catch" récupère l'erreur et affiche un message au lieu de poursuivre l'enregistrement. Après l'ajout, la liste de mots mémorisée est réinitialisée.

 Il faut noter une différence entre le message affiché et l'enregistrement : trouver le mot en testant toutes les lettres affiche bien la victoire, mais "test_letter()" ne renseigne pas "$_SESSION['victory']". La condition d'export n'est donc pas déclenchée pour cette victoire. De plus, quand la victoire ou la défaite est enregistrée dans la session, "affichage()" rappelle "export_bdd()" à chaque affichage de la page, sans vérifier si le résultat a déjà été sauvegardé. La fonction "save_game()" existe aussi dans functions.php, mais pendu.php ne l'appelle pas dans le parcours actuel.

 Récapitulatif :
 La fonction affichage() présente le mot et les essais, vérifie la fin de partie et demande l'enregistrement du résultat. coeur() affiche les vies, end_game() marque la défaite et export_bdd() ajoute la partie à la base de données.

 IVème partie/Functions pour la page "TableScore.php" :
 La page "TableScore.php" utilise les fonctions suivantes :
     difficulty_theme_btn();
     score_board($dbh, $difficulty, $theme);

 La fonction "difficulty_theme_btn()" enregistre dans la session les boutons de difficulté et de thème sélectionnés. Elle utilise des conditions pour associer les noms envoyés par le formulaire aux valeurs attendues dans la base de données. Les scores ne sont chargés qu'une fois que la session contient à la fois une difficulté et un thème.

 La fonction "score_board($dbh, $difficulty, $theme)" prépare la requête SQL du classement. "JOIN" relie les tables "games", "users" et "words" grâce aux identifiants correspondants : nous pouvons ainsi associer chaque résultat au joueur et au thème du mot. "SUM(games.points)" additionne les points d'un joueur. "GROUP BY" regroupe les résultats par joueur, difficulté et thème, et "ORDER BY points DESC" classe les totaux du plus élevé au plus faible. Les filtres "WHERE" limitent le classement à la difficulté et au thème choisis.

 Récapitulatif :
 La fonction difficulty_theme_btn() mémorise les filtres choisis. score_board() rassemble les parties correspondantes, calcule le total des points de chaque joueur et renvoie le classement.

 Vème partie/Functions pour la page "new_word_visual_table_for_admin.php" :
 Cette page permet à l'administrateur de consulter les propositions et de les accepter ou de les refuser. Elle utilise :
     theme();
     validate_reject_btn($dbh);
     new_word_board($dbh);

 La fonction "new_word_board($dbh)" récupère les propositions dans "words_in_waiting". "ORDER BY id DESC" les trie de la plus récente à la plus ancienne. La page parcourt ensuite les résultats et affiche chaque mot, son thème et sa difficulté.

 La fonction "validate_reject_btn($dbh)" distingue deux actions grâce aux boutons "validate_id" et "reject_id". La valeur envoyée par le formulaire est convertie en entier avec "(int)". Pour une validation, la fonction récupère d'abord la proposition avec un "SELECT". Si elle existe, une requête "INSERT INTO" l'ajoute à la table "words", puis une requête "DELETE" la supprime de la liste d'attente. Pour un refus, la requête "DELETE" retire directement la proposition de "words_in_waiting". Ainsi, une proposition validée ne reste pas dans la liste en attente.

 Récapitulatif :
 La fonction new_word_board() affiche les propositions les plus récentes. validate_reject_btn() ajoute un mot accepté à la liste du jeu, ou supprime une proposition refusée.

 VIème partie/Functions pour les pages "connexion.php" et "register.php" :
 La page "connexion.php" appelle "connexion($dbh)". Lorsque le formulaire est envoyé et que les champs ne sont pas vides, la fonction cherche le compte associé à l'adresse courriel. "password_verify()" compare le mot de passe saisi avec la version protégée qui se trouve dans la base de données. Si les informations correspondent, le pseudo, l'adresse courriel et l'identifiant du compte sont enregistrés dans la session, puis la personne est redirigée vers index.php.

 Récapitulatif :
 La fonction connexion() vérifie l'adresse courriel et le mot de passe, puis ouvre la session du compte si les informations sont correctes.

 La page "register.php" appelle "register_page($dbh)". Cette fonction récupère le pseudo, l'adresse courriel et le mot de passe, puis vérifie que les champs ne sont pas vides. "filter_var()" contrôle la forme de l'adresse courriel et "preg_match()" vérifie les règles demandées pour le mot de passe. Les conditions "||" signifient « ou » : si l'une des règles du mot de passe n'est pas respectée, un message d'erreur est ajouté à la liste "$errors".

 Si les champs respectent les règles, deux requêtes vérifient que le pseudo et l'adresse courriel ne sont pas déjà utilisés. Le mot de passe est ensuite transformé avec "password_hash()" avant son enregistrement dans la table "users". "lastInsertId()" récupère l'identifiant du compte qui vient d'être créé. La fonction renseigne les données de session et redirige vers index.php.  La page contient bien un affichage prévu pour les messages présents dans "$errors". Cependant, la fonction crée sa propre variable "$errors" et ne la renvoie pas à register.php : en PHP, une variable créée dans une fonction reste locale à cette fonction. Dans l'état actuel, la page ne récupère donc pas ces messages pour les afficher.

 Récapitulatif :
 La fonction register_page() valide les informations, vérifie que le pseudo et l'adresse courriel sont disponibles, protège le mot de passe et crée le compte.

 Enfin, la page "the_legend_of_star_wars.php" appelle également "theme()" afin de gérer les choix de thème et le bouton de retour. La page "rule_pendu.php" charge le fichier functions.php, mais n'appelle actuellement aucune fonction de ce fichier. Le fichier "Deconnexion.php" vide directement la session et redirige vers index.php, sans utiliser functions.php.
