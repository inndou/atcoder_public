
function mainWbc0013b() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const [n, m] = stdins[0].split(" ").map(Number);

    const pairs: Record<number, boolean>[] = Array.from({length: n}, () => []);
    const visiteds = new Set()
    let ans = 0;
    for(let i = 0; i < m; i++) {
        let [a, b] = stdins[i + 1].split(" ").map(Number);
        pairs[a] ??= {};
        pairs[a][b] = true;
        if(b in pairs && a in pairs[b]) {
            if(a > b) {
                [a, b] = [b, a];
            }
            if(visiteds.has(`${a}:${b}`)) continue;
            visiteds.add(`${a}:${b}`);
            ans++;
        }
    }
    console.log(ans)
}

mainWbc0013b();

