
const mainAbc060b = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const  [a, b, c] = stdin.split(" ").map((x: string) => parseInt(x));
    if(a - b > c) {
        console.log('Yes');
    } else {
        console.log('No');
    }
}

mainAbc060b();