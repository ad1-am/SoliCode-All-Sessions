create database if not exists bibliotheque;
use bibliotheque;
create table if not exists categories(
id int  auto_increment primary key ,
nom varchar(50) not null,
description varchar(150)
);

create table if not exists livres(
id int auto_increment primary key,
titre varchar(100) not null,
auteur varchar(100) not null,
annee_publication int,
prix decimal(6,2),
disponible BOOLEAN ,
categorie_id int ,
FOREIGN KEY  (categorie_id) REFERENCES categories(id)
);

insert categories(nom,description) values("Informatique","Livres sur la programmation"),
("Roman","Romans et littérature"),
("Science","Livres scientifiques");

insert livres(titre,auteur,annee_publication,prix,disponible,categorie_id) values("PHP pour débutants","Jean Martin",2022,120,1,1),
("Apprendre SQL","Sara Ali",2023,150,1,1),
("Le Petit Prince","Antoine de Saint-Exupéry",1943,80,1,2),
("Les Misérables","Victor Hugo",1862,100,0,2),
("L’univers","Marc Dupont",2021,200,1,3),
("JavaScript moderne","Paul Bernard",2024,120,0,1),
("La science du vivant","Nadia Karim",2020,130,1,3);


-- 5.	Afficher tous les livres.

select * 
from livres;

-- 6.	Afficher uniquement les titres et les auteurs des livres.

select titre ,auteur
from livres;

-- 7.	Afficher les livres dont le prix est supérieur à 120 DH.

select *
from livres
where prix > 120 ;


-- 7.	Afficher les livres dont le prix est supérieur à 120 DH.

select *
from livres
where disponible = true;


-- 9.	Afficher les livres publiés après l’année 2020.

select *
from livres
where annee_publication > 2020;

-- 10.	Afficher les livres dont le prix est compris entre 100 et 180 DH.
select * 
from livres 
where prix between 100 and 180 ;

-- 11.	Afficher les livres dont le titre contient le mot « JavaScript ».

select *
from livres
where titre like "%JavaScript%";

-- 12.	Afficher les livres classés par prix décroissant.

select *
from livres 
order by prix desc;



-- 13.	Afficher les trois livres les plus chers.

select * 
from livres 
order by prix desc
limit 3;

-- 14.	Afficher le nombre total de livres.

select count(*) as countLivres
from livres ; 

-- 15.	Afficher le prix moyen des livres.

select round(avg(prix) ,2) as moyene
from livres ;

-- 16.	Afficher le prix le plus élevé parmi les livres.
select max(prix) as prixMax 
from livres ;

-- 17.	Afficher le livre le plus cher par catégorie.
select categorie_id,max(prix) as maxPrix
group by categorie_id;


