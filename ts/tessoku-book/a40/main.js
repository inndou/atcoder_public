const mainTessokuA40 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const n = Number(stdins[0]);
    //	const [n, m] = stdins[0].split(" ").map(Number);
    const as = stdins[1].split(" ").map(Number);
    //	let as = [];
    //	for(let i = 0; i < n; i++) {
    //		as.push(stdins[0].split(" "));
    //	}
    const dists = {};
    for (let a in as) {
        dists[a] ??= 0;
        dists[a]++;
    }
    let ans = 0;
    for (let value of Object.values(dists)) {
        ans += combination(value, 2);
    }
    console.log(ans);
    // TODO no集計
};
function combination(n, r) {
    let numerator = factorial(n);
    let denominator = factorial(n - r) * factorial(r);
    return Math.floor(numerator / denominator);
}
function factorial(n) {
    if (n == 1) {
        return 1;
    }
    return n * factorial(n - 1);
}
mainTessokuA40();
//# sourceMappingURL=main.js.map