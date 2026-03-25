
function mainWbc0015b() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const [n, k] = stdins[0].split(" ").map(Number);
    const ps = stdins[1].split(" ").map(Number);

    for(let i = 0; i < n; i++) {
        if(ps[i] >= k) {
            console.log(i + 1);
            return;
        }
    }
    console.log(-1)
}

mainWbc0015b()

