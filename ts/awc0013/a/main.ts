
function mainWbc0013a() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const [a, b, c] = stdins[0].split(" ").map(BigInt);

    if(b <= a) {
        console.log(0n.toString())
    } else {
        console.log(((b - a) * c).toString());
    }
}

mainWbc0013a();

