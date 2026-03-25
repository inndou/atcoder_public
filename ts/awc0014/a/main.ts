
function mainWbc0015a() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const as = stdins[0].split(" ").map(Number);
    const bs = stdins[1].split(" ").map(Number);
    let ans = 0;
    for(let i = 0; i < 7; i++) {
        ans += as[i] * bs[i];
    }
    console.log(ans);

}

mainWbc0015a();

