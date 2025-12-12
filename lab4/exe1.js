

function areaTriangle(a, b, c){
    if(a + b<= c || a + c <= b|| b+c<= a){
        console.log("invalid triangle sides");
    }
    const s = (a+b+c)/2;
    const area = Math.sqrt(s*(s-a)*(s-b)*(s-c));
    return area;
}

const sideA = 5;
const sideB = 6;
const sideC = 7;
const triangleArea = areaTriangle(sideA, sideB, sideC);
console.log('the area of the triange is: ' + triangleArea);

