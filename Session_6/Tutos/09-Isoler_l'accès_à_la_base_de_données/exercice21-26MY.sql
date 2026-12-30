/* Q21 */
select titre,nom 
from livres
inner join categories on 
categories.id = livres.categorie_id;
/* Q22 */
select livres.*
from livres
inner join categories on 
categories.id = livres.categorie_id
where nom = 'Informatique';
/* Q23 */
select titre,nom
from livres
inner join categories on 
categories.id = livres.categorie_id
where disponible= 1;
/* Q24 */
select titre, auteur,nom
from livres
inner join categories on
categories.id = livres.categorie_id
where annee_publication >=2022;
/* Q25 */
select nom , count(livres.id) as nbLivres
from livres
inner join categories on
categories.id = livres.categorie_id
group by nom;

/* Q26 */
select nom , count(livres.id) as nbLivres
from livres
inner join categories on
categories.id = livres.categorie_id
group by nom
having count(livres.id) > 2;