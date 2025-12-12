function checkNumbers (a, b){
    return (a === 50 || a+b === 50);

}
const num1 = prompt("enter num1: ");
const num2 = prompt("enter num2: ");
console.log(checkNumbers(num1, num2));