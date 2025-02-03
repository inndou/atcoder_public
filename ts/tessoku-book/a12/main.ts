
function mainTessokuA12() {
    const stdin = require('fs').readFileSync('/dev/stdin', 'utf8');
    const stdins = stdin.split("\n");

    const [n, k] = stdins[0].split(" ").map(Number);
    const as = stdins[1].split(" ").map(Number);

    let ok = 0;
    let ng = 10 ** 9 + 1;
    while (ng - ok > 1) {
        let mid = Math.floor((ng + ok) / 2);
        if(count(mid, as) < k) {
            ok = mid;
        } else {
            ng = mid;
        }
    }

    console.log(ok + 1)
}

function count(t: number, as: number[]): number{
    let value = 0
    for(const a of as) {
        value += Math.floor(t / a)
    }
    return value;
}

mainTessokuA12();



