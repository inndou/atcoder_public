
function mainWbc0002b() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const [n, m, k] = stdins[0].split(" ").map(Number);
    const as = stdins[1].split(" ").map(Number);
    const bs = stdins[2].split(" ").map(Number);

    const bSet = new Set()
    for(let i = 0; i < m; i++) {
        bSet.add(bs[i]);
    }
    // console.log(bSet)
    let sum = 0;
    let cnt = 0;
    for(let i = 0; i < n; i++) {
        const a = as[i];
        if (bSet.has(i + 1) && a < k) {
            sum += a;
            cnt++;
        }
    }
    console.log(cnt, sum);
}

mainWbc0002b();

