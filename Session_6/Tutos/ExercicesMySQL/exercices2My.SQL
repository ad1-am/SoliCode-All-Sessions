
/*Q1*/
use restaurant ;
select client.nomClient,commande.*
from client 
inner join commande
on commande.idClient = client.idClient
where client.nomClient='Amina Benali';



/*Q2*/
use restaurant;
select plat.*, commande.numCommande
from plat
inner join Comporte
on Comporte.idPlat = plat.idPlat
inner join commande
on commande.numCommande = Comporte.numCommande
where commande.numCommande = 101;


/*Q3*/
use restaurant;
select SUM(prixPlat*quantite) as sommePrix
from plat
inner join Comporte
on Comporte.idPlat = plat.idPlat
inner join commande
on commande.numCommande = Comporte.numCommande
where commande.numCommande = 101;


/*Q4*/
use restaurant;
select plat.nomPlat,count(Comporte.numCommande) as countCommande
from plat
inner join Comporte
on Comporte.idPlat = plat.idPlat
inner join commande
on commande.numCommande = Comporte.numCommande
where plat.nomPlat='Harira';