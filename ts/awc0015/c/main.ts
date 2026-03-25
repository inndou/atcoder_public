
function mainWbc0015c() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const [n] = stdins[0].split(" ").map(Number);

    const pqCnts: Record<number, number>[]
        = Array.from({length: n}, (): Record<number, number>   => {return {}});
    const sums: number[] = []
    for(let i = 0; i < n; i++) {
        const [p, q] = stdins[i + 1].split(" ").map(Number);

        pqCnts[p][q] ??= 0;
        pqCnts[p][q] ++;
        sums[p] ??= 0;
        sums[p] ++;
    }

    let ans = 0n;
    for(let p = 0; p < pqCnts.length; p++) {
        const qCnts = pqCnts[p];
        for(const [q, cnt] of Object.entries(qCnts)) {
            ans =  ans + BigInt(cnt) * BigInt(sums[p] - cnt);
        }
    }
    if(ans === 0n) {
        console.log(0);
    } else {
        console.log((ans / 2n).toString());
    }
}

mainWbc0015c();

