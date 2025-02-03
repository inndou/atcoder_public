
function tessokuA14() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf-8");
    const stdins = stdin.trim().split("\n");
    const [n, k] = stdins[0].split(" ").map(Number);
    const as = stdins[1].split(" ").map(Number);
    const bs = stdins[2].split(" ").map(Number);
    const cs = stdins[3].split(" ").map(Number);
    const ds = stdins[4].split(" ").map(Number);


    const ab_set = new Set();
    for(const a of as) {
        for(const b of bs) {
            ab_set.add(a + b);
        }
    }

    for(const c of cs) {
        for (const d of ds) {
            if(ab_set.has(k - (c + d))) {
                console.log("Yes");
                return;
            }
        }
    }
    console.log("No");
}

tessokuA14();