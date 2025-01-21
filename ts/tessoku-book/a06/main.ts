
function mainTessokuA06() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf-8");
    const stdins = stdin.split("\n");
    const [n, q] = stdins[0].trim().split(" ").map(Number);
    const as = stdins[1].trim().split(" ").map(Number);

    const dists = [];
    dists[0] = 0;
    for(let i = 1; i <= n; i++) {
        dists[i] = dists[i - 1] + as[i - 1];
    }

    for(let i = 0; i < q; i++) {
        const [l, r] = stdins[i + 2].split(" ").map(Number);
        console.log(dists[r] - dists[l - 1]);
    }
}

mainTessokuA06();

