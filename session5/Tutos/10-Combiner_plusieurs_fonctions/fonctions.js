function calculerSomme(tableau){
    let somme=0;
    for(let i=0;i<tableau.length;i++){
        somme+=tableau[i];
    }
    return somme;
    
}
function calculerMoyenne(tableau){
    moyenne=calculerSomme(tableau)/tableau.length;
    return moyenne;
}
function trouverMaximum(tableau){
    let max=tableau[0];
    for(let j=1;j<tableau.length;j++){
        
        if(tableau[j]>max){
            max=tableau[j];
        }
    }
    return max;
}
notes = [15, 12, 18, 11];
console.log("le moyenne des nobre de tablaux est :",calculerMoyenne(notes));
console.log("la plus grande note est :",trouverMaximum(notes));