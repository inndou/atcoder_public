
function mainTessokuA11() {
    const stdin = require('fs').readFileSync("/dev/stdin", "utf-8")
    const stdins = stdin.split("\n");
    const [n, x] = stdins[0].split(" ").map(Number);
    const as = stdins[1].split(" ").map(Number);

    let ok = -1
    let ng = as.length
    while (ng - ok > 1) {
        let mid = Math.floor((ok + ng) / 2)
        if(as[mid] <= x) {
            ok = mid;
        } else {
            ng = mid;
        }
    }

    console.log(ok + 1)
}

mainTessokuA11();