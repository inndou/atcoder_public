debugger;
const mainTessokuA03 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    debugger;
    const [n, k] = stdins[0].split(" ").map(Number);
    const ps = stdins[1].split(" ").map((x) => parseInt(x));
    const qs = stdins[2].split(" ").map(Number);
    for (let i = 0; i < n; i++) {
        for (let j = 0; j < n; j++) {
            if (ps[i] + qs[j] === k) {
                console.log("Yes");
                return;
            }
        }
    }
    console.log("No");
};
mainTessokuA03();
//# sourceMappingURL=main.js.map