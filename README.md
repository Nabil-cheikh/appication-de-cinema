# Movie Tracker

Projet d'application de cinéma utilisant l'API de The Movie Database. L'objectif de développer cette application étant de replonger dans la peau du développement web sans l'abstraction de frameworks que l'on connait aujourd'hui.

De ce fait, pour faire fonctionner ce site en tant que développeur, il faut passer par des étapes assez lourdes :

- Créer un extra movie-tracker.conf pour configurer une virtual host écoutant le port 80 pointant vers le chemin du projet.
- Inclure la conf movie-tracker dans la conf httpd
- S'assurer que l'inclusion de vhost est décommentée
- "Listen" bien configuré au port 80

Un long travail d'ops. Sans parler de la configuraiton PHP et MariaDB. C'est en faisant cette tâche que je me suis rendu compte de la facilité que l'on a aujourd'hui grâce à Node, NPM et Docker pour lancer en quelques lignes un environnement prêt au développement.

---

Pour communiquer avec TMDb, il faut vous munir d'une clé API du site, que vous fournissez dans un fichier `config/secrets.php`.

Le projet est libre de droit
