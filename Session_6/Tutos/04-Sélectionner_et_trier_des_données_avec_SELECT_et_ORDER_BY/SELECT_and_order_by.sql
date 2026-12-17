use blog_n1;
-- 1. Sélection de toutes les colonnes

select *
from articles;


-- 2. Projection de colonnes ciblées
select titre,image,date_creation,categorie_id
from articles ;

-- 3. Sélection avec tri chronologique décroissant et limite
select id,titre,image,date_creation,categorie_id
from articles order by date_creation desc limit 6;