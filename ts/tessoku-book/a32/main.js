const mainTessokuA32 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0]);
    const [n, a, b] = stdins[0].split(" ").map(Number);
    //	const as = stdins[0].split(" ");
    //	let as = [];
    //	for(let i = 0; i < n; i++) {
    //		as.push(stdins[0].split(" "));
    //	}
    const dps = Array(n + 1).fill(false); // 先手必勝 true
    // 先手
    for (let i = 0; i <= n; i++) {
        if (dps[i - a] && i >= a) {
            dps[i] = false;
        }
        else if (dps[i - b] && i >= b) {
            dps[i] = false;
        }
        else {
            dps[i] = true;
        }
    }
    if (dps[n]) {
        console.log('First');
    }
    else {
        console.log('Second');
    }
};
mainTessokuA32();
//# sourceMappingURL=main.js.map