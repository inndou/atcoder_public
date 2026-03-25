
function mainWbc0012b() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const [n, t, c, d] = stdins[0].split(" ").map(Number);
    const ws = stdins[1].split(" ").map(Number);

    let ans = 0;
    for(let i = 0; i < n; i++) {
        if(ws[i] >= t) {
            if(d > c) {
                ans += c;
            } else {
                ans += d;
            }
        }
    }

    console.log(ans)
}

mainWbc0012b();

