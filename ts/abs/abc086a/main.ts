
const mainAbc086a = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8");
    const [a, b] = stdin.split(" ").map((x: string) => parseInt(x));
    if((a * b) % 2 === 0) {
        console.log("Even");
    } else {
        console.log("Odd");
    }
}

mainAbc086a();