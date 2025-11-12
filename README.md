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

Le but à plus-ou-moins long terme est de gérer la table `watch_entries` afin de sauvegarder les films ou séries vues par un utilisateur. Pour le moment, la table qu'il faut pour tester l'app est `users` ayant ce schéma : 
<img width="856" height="140" alt="image" src="https://github.com/user-attachments/assets/99337eff-7395-4264-a6a1-c664b31c3bc0" />

---

Voici un aperçu de l'application développée :

<img width="1503" height="984" alt="image" src="https://github.com/user-attachments/assets/b4fdb5da-de8b-419b-a793-dbfe6d389ec3" />
<img width="1441" height="964" alt="image" src="https://github.com/user-attachments/assets/63f099c4-3e81-4a76-ae44-9b6f5622275c" />
<img width="1059" height="675" alt="image" src="https://github.com/user-attachments/assets/2eb3098e-c102-4090-8463-7a586ec1662e" />

---
Le projet est libre de droit
