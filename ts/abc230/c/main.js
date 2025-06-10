function min(x, y) {
    if (x > y) {
        return y;
    }
    return x;
}
function max(x, y) {
    if (x > y) {
        return y;
    }
    return x;
}
const mainAbc230c = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, a, b] = stdins[0].trim().split(" ").map(BigInt);
    const [p, q, r, s] = stdins[0].trim().split(" ").map(BigInt);
    for (let i = p; i < q; i++) {
        for (let j = r; j < s; j++) {
            if (i - a !== j - b) {
                // console.log(".");
                process.stdout.write(".");
                continue;
            }
            // i = a + k, j = b + k
            // i - a = k, j - b = k
            if (max(1n, 1n - b + a) <= i
                && i <= min(n, n - b + a)) {
                // success
                console.log("#");
                continue;
            }
            // i = a + k, j = b + k
            // i - a = k, j - b = k
            if (max(1n, b - n + a) <= i
                && i <= min(n, b - 1n + a)) {
                // success
                console.log("#");
                continue;
            }
            console.log(".");
        }
        console.log();
    }
    //	const as = stdins[0].trim().split(" ");
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
};
mainAbc230c();
//# sourceMappingURL=main.js.map