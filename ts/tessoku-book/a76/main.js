const bisectLeftTessokuA76 = (array, target) => {
    let ok = -1;
    let ng = array.length;
    while (ng - ok > 1) {
        const mid = Math.floor((ng + ok) / 2);
        if (array[mid] < target) {
            ok = mid;
        }
        else {
            ng = mid;
        }
    }
    return ++ok;
};
const bisectRightTessokuA76 = (array, target) => {
    let ok = -1;
    let ng = array.length;
    while (ng - ok > 1) {
        const mid = Math.floor((ng + ok) / 2);
        if (array[mid] <= target) {
            ok = mid;
        }
        else {
            ng = mid;
        }
    }
    return ++ok;
};
const mainTessokuA76 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, w, l, r] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
    const xs = stdins[1].trim().split(" ").map(Number);
    const dps = Array(n + 1).fill(0);
    dps[0] = 1;
    let startPos = 0;
    let startDist = 0;
    for (let i = 1; i <= n; i++) {
        if (i > 1) {
            startPos = i;
            startDist = xs[startPos - 1];
        }
        const leftPos = bisectLeftTessokuA76(xs, startDist + l);
        const rightPos = bisectRightTessokuA76(xs, startDist + r) - 1;
        console.log(startDist + l, startPos + r);
        console.log(leftPos, rightPos);
    }
    // TODO
};
mainTessokuA76();
//# sourceMappingURL=main.js.map