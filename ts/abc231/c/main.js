function bisecLeft(array, x) {
    let ok = -1;
    let ng = array.length;
    while (ng - ok > 1) {
        const mid = Number(Math.floor((ok + ng) / 2));
        if (array[mid][0] < x) {
            ok = mid;
        }
        else {
            ng = mid;
        }
    }
    return ++ok;
}
const mainA231c = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, q] = stdins[0].trim().split(" ").map(Number);
    const as = stdins[1].trim().split(" ").map(Number);
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
    const dists = {};
    as.forEach((a) => {
        dists[a] ??= 0;
        dists[a]++;
    });
    const targets = [];
    for (const [key, number] of Object.entries(dists)) {
        const keyNum = Number(key);
        targets.push([keyNum, number]);
    }
    const cums = [];
    cums[0] = 0;
    let keyPre = 0;
    for (let i = 1; i <= targets.length; i++) {
        const key = targets[i - 1][0];
        cums[key] = cums[keyPre] + targets[i - 1][1];
        keyPre = key;
    }
    targets.sort((x, y) => x[0] - y[0]);
    // console.log(targets)
    // console.log(cums)
    for (let i = 0; i < q; i++) {
        const x = Number(stdins[i + 2].trim());
        const key = bisecLeft(targets, x);
        console.log(n - cums[targets[key - 1][0]]);
    }
};
mainA231c();
//# sourceMappingURL=main.js.map