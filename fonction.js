function calculerSurface(longueur, largeur){
    return longueur * largeur;
}

function estGrand(surface){
    return surface>=100;
}

let surface=calculerSurface(20,40);
let grandePiece=estGrand(surface);
console.log("Surface calculée : " + surface + " m²");
console.log("Grande pièce : " + grandePiece);