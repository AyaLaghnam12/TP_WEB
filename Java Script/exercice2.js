// Question 1:

function contientNombre(n) {
    let tableau = Array.from({ length: 100 }, (_, i) => i + 1); 
    return tableau.includes(n) ? "Le nombre est présent dans le tableau." : "Le nombre n'est pas dans le tableau.";
}


console.log(contientNombre(50)); 
console.log(contientNombre(150)); 

// Question 2 :

function somme(a, b) {
    if (typeof a === "number" && typeof b === "number") {
        return a + b;
    } else {
        return "Erreur : Veuillez entrer deux nombres.";
    }
}


console.log(somme(10, 20));
console.log(somme("10", 20)); 


//Question3:

function estEmailValide(email) {
    let regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    return regex.test(email) ? "Email valide." : "Email invalide.";
}


console.log(estEmailValide("ayalaghnam@gmail.com")); 
console.log(estEmailValide("aya@com")); 
console.log(estEmailValide("laghnam@.com")); 
