
function mainWbc0012c() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const [n, k, m] = stdins[0].split(" ").map(Number);
    const hs = [];
    const ps = [];
    for (let i = 0; i < n; i++) {
        const [h, p] = stdins[1 + i].split(" ").map(Number)
        hs.push(h)
        ps.push(p)
    }

    const g0s = [];
    const g1s = [];
    for(let i = 0; i < n; i++) {
        if(hs[i] === 0) {
            g0s.push(ps[i])
        } else {
            g1s.push(ps[i])
        }
    }

    g0s.sort((x, y) => y - x);
    g1s.sort((x, y) => y - x);
    // console.log(g0s)
    // console.log(g1s)
    if(g0s.length < k - m || g1s.length < m) {
        console.log(-1)
    } else {
        const anss = [...g0s.slice(0, k - m), ...g1s.slice(0, m)]
        console.log(anss.reduce((x, y) => x + y))
    }

}

mainWbc0012c();

