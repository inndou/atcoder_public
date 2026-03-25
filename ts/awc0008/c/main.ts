
function mainWbc0008c() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const [n, k] = stdins[0].split(" ").map(Number);
    const as = stdins[1].split(" ").map(Number);

    console.log(as)
    const cums = Array(n + 1).fill(0);
    for(let i = n - 1; i >= 0; i--) {
        cums[i] = cums[i + 1] + as[i];
    }
    console.log(cums)
}

mainWbc0008c();

