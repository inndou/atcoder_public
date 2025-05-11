function sqrt(value) {
    if (value < 0n) {
        throw 'square root of negative numbers is not supported';
    }
    if (value < 2n) {
        return value;
    }
    function newtonIteration(n, x0) {
        const x1 = ((n / x0) + x0) >> 1n;
        if (x0 === x1 || x0 === (x1 - 1n)) {
            return x0;
        }
        return newtonIteration(n, x1);
    }
    return newtonIteration(value, 1n);
}
sqrt(BigInt(9));
const mainAbc227c = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const n = BigInt(stdins[0].trim());
    //	const [n, m] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
    let ans = 0n;
    for (let i = 1n; i * i <= n; i++) {
        const bc = n / 1n;
        ans += sqrt(bc);
    }
    console.log(ans);
};
mainAbc227c();
//# sourceMappingURL=main.js.map