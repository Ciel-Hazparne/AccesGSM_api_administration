# Projet Partage d’accès et d’équipement par GSM 2025 - Lionel et Xan
## Présentation générale
Deux communes du Pays Basque rencontrent des difficultés récurrentes dans la gestion des accès à leurs équipements collectifs. Les dispositifs actuellement en place — 
distribution manuelle de clés, claviers à codes, ou badges RFID — sont souvent vétustes, non maintenus, et parfois laissés sans suivi par les prestataires initiaux.
Cette situation engendre des pertes de clés, des retards d’accès, des risques de sécurité, et des contraintes logistiques importantes, en particulier pour les services techniques municipaux.  
Dans ce contexte, nos enseignants nous ont confié le développement d’une solution innovante et dématérialisée, permettant de commander les accès par simple appel GSM, sans nécessiter de smartphone ni d’application.
Ce système, basé sur une architecture Arduino couplée à une base de données distante, se veut simple à installer, peu coûteux, et facilement intégrable dans des infrastructures existantes. Il peut venir remplacer un
système en place ou le compléter selon les besoins.

## Partie de Lionel
### Conception et développement de la partie backend et de l'API
Dans le cadre du projet Accès GSM, ma responsabilité principale a été la conception de la base de données et le développement de la partie backend, sous la forme d'une API REST. L'objectif majeur de cette API est de 
permettre la vérification, via une requête GET et un numéro de téléphone, de l'existence , ou pas, d'une réservation valide. Cette vérification doit aboutir à une réponse au format HTML, spécifiquement pour assurer la compatibilité avec le module GSM.
Mes missions ont inclu :
- La mise en place et la configuration du composant API Platform au sein de l'application Symfony pour structurer l'accès aux données.
- Le développement d'un contrôleur Symfony dédié pour gérer la logique de la requête de vérification par numéro de téléphone.
- L'implémentation de la récupération des données des bénéficiaires et de leurs réservations depuis la base MySQL, en utilisant Doctrine ORM.
- La génération d'une réponse HTML dynamique intégrant les informations de réservation récupérées
- L'échange constant avec mes coéquipiers pour définir les champs nécessaires à la base de données et assurer la cohérence des traitements entre les différentes parties du projet, notamment avec le module GSM (E3) et la gestion des données (E4).

## Partie de Xan
Ma tâche durant ce projet est de créer une interface de gestion des réservations, accès et utilisateurs.  
Pour cela, il nous faut un côté utilisateur qui lui pourra visualiser les données sous forme de tableau et un autre côté administrateur qui permettrait de gérer les utilisateurs, les accès et les résevrations.
Le site web doit comprendre plusieurs parties :
- Partie administration pour gérer les tableaux, supprimer, ajouter ou modifier les données.
- Partie usager qui permet de visualiser les réservations.


## Technologies utilisées

- Symfony 6.4
- API Platform 4.1
- WebPack Encore
- Doctrine ORM
- MySQL
- PHP 8.4
- Postman / cURL pour les tests
