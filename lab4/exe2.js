function isLeapYear (year) {
    return (year % 4 == 0 && year % 100 != 0&& year % 400 == 0);
}

let year =prompt("ter year: ");
console.log("the year you entered is leapyear?:" + isLeapYear(year));