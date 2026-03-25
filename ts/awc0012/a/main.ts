
function mainWbc0012a() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const [n, t] = stdins[0].split(" ").map(Number);
    const hs = stdins[1].split(" ").map(Number);
    const cs = stdins[2].split(" ").map(Number);

    let ans = 0;
    for(let i = 0; i < n; i++) {
        const h = hs[i];
        if(h <= t) {
            ans += cs[i];
        }
    }
    console.log(ans)
}

mainWbc0012a();

