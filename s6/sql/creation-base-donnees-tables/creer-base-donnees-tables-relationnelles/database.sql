create database if not exists blog_n1;
use blog_n1;
-- Table des administrateurs du blog
create table if not exists utilisateur(
id int auto_increment primary key,
nom varchar(50) not null,
prenom varchar(50) not null,
email varchar(100) not null unique,
mot_de_passe varchar(255) not null
);
-- Table des auteurs d'articles
create table if not exists auteurs(
id int auto_increment primary key,
nom varchar(50)not null,
prenom varchar(50) not null,
image_profil varchar(255) default null
);
-- Table des catégories d'articles
create table if not exists categories (
id int auto_increment primary key,
libelle varchar(50) not null,
couleur varchar(20) not null default 'bleu'
);
-- Table des articles reliée aux catégories et aux auteurs
create table if not exists articles(
id int auto_increment  primary key,
titre varchar(255) not null,
contenue text not null,
image varchar (255),
date_creaction datetime not null default current_timestamp,
categorie_id int not null,
auteur_id int not null,
constraint fk_article_categorie foreign key (categorie_id) references categorie(id) on delete cascade,
constraint fk_article_auteur foreign key (auteur_id) references auteurs(id) ON DELETE CASCADE

);
insert into  blog_n1.utilisateur(nom,prenom,email,mot_de_passe)
values
('youssef','ibrahimi','ibrahimiyouxxef42@gmail.com','9876'),
('imran','ibra','imran2@gmail.com','1234'),
('simo','himi','simo142@gmail.com','2014'),
('adam','alami','adamalami52@gmail.com','2020'),
('ayoub','khlinsi','khlinsiay242@gmail.com','2018'),
('omar','siit','omar22@gmail.com','1000');

select id,nom,prenom
from utilisateur
order by id asc
limit 3;\insert into blog_n1.articles(titre,contenue,categorie_id,auteur_id)
values 
('UI / UX','Design UI/UX',2,3),
('devloppment','devvvevevevev',1,2);
select * from articles
join categories on articles.categorie_id = categories.id;
select * from articles
join auteurs on articles.auteur_id = auteurs.id;


insert into blog_n1.articles(titre,contenue,categorie_id,auteur_id)
values 
('UI / UX','Design UI/UX',2,3),
('devloppment','devvvevevevev',1,2);
select 
articles.id,
articles.titre,
articles.contenue,
articles.date_creaction,
auteurs.nom,
auteurs.prenom
from articles

join categories on
articles.categorie_id = categories.id

join auteurs on
 articles.auteur_id = auteurs.id;

