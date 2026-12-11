// 1. Inversion avec une boucle
function reverseWithLoop(str) {
    let reversed = "";
    for (let i = str.length - 1; i >= 0; i--) {
        reversed += str[i];
    }
    return reversed;
}

// 2. Inversion avec une fonction 
function reverseWithFunction(str) {
    return str.split("").reverse().join("");
}

// Test des fonctions
console.log(reverseWithLoop("WayToLearnJS"));  
console.log(reverseWithFunction("WayToLearnJS"));  
