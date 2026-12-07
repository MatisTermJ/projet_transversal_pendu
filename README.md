Projet d'Antonin, Abdelaziz et Matis



Le pendu

Après avoir choisi les thèmes sur la page précédente, on doit maintenant choisir la difficulté qu'aura le mot. Une fois la difficulté et le thème du mot choisis, on importe tous les mots de la base ayant cette difficulté et ce thème. On en fait une liste dans laquelle on tire un index aléatoire, qui sera le mot de la partie. On initialise également, s'il n'existe pas, le compteur d'essais restants et le nombre de lettres à révéler en fonction de la difficulté. On définit deux variables « previous_ » en cas de changement de difficulté ou de thème.

Ensuite, la partie débute : on réinitialise toutes les variables de jeu pour effacer toute trace de jeu indésirable, que l'on fasse « New word » ou que l'on change simplement de thème et/ou de difficulté. On révèle ensuite la ou les lettres de début de jeu, que l'on met dans le tableau des lettres trouvées.

Une fois la partie lancée et le mot choisi, on récupère depuis la base de données son id et sa valeur de points afin de faire l'export en fin de jeu.

Ensuite, deux possibilités s'offrent à nous. La première est de tester une lettre. On vérifie bien que la chaîne de caractères donnée est de longueur un. Si la lettre se trouve dans la liste des lettres contenues dans le mot, alors on la révèle, on la passe en vert et on l'ajoute aux lettres trouvées et aux essais. Mais si la lettre n'est pas dans le mot, alors on la met en rouge, on l'enregistre dans les essais et on enlève un essai. L'autre possibilité, c'est de tester un mot. Si le mot correspond au mot caché, alors on met l'essai en vert, on initialise la variable de victoire et on ajoute un bonus de points. Dans le cas contraire, l'essai passe en rouge et l'on perd 2 essais, qui s'arrondissent à 0 s'il ne nous en restait plus qu'un seul.

Ensuite, on affiche sur la page le résultat de nos tests. On affiche d'abord les cœurs, qui représentent le nombre d'essais restants, puis le mot avec des « _ » pour les lettres non trouvées, les lettres de l'alphabet, testées ou non (vert-gris-rouge), nos essais, et le mot si l'on est admin, pour faire des tests. On affiche ensuite un message de défaite si le nombre d'essais tombe à 0 (une fonction check est appelée à chaque fin de tour pour vérifier si le nombre d'essais restants passe en dessous de 0), ou un message de victoire si l'on a trouvé le mot en testant chaque lettre ou en le devinant.

Quel que soit le résultat de la partie, les boutons pour tester un mot ou une lettre deviennent inaccessibles jusqu'à ce qu'on redémarre une partie.

Les données sont envoyées dans la base de données afin d'être réutilisées dans le tableau de score
