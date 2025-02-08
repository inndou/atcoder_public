var mainTessokuA16 = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    var n = Number(stdins[0]);
    //	const [n, m] = stdins[0].split(" ").map(Number);
    var as = stdins[1].split(" ").map(Number);
    var bs = stdins[2].split(" ").map(Number);
    //	let as = [];
    //	for(let i = 0; i < n; i++) {
    //		as.push(stdins[0].split(" "));
    //	}
    var dps = Array(n + 1).fill(Number.MAX_SAFE_INTEGER);
    dps[0] = 0;
    for (var i = 0; i < n; i++) {
        // 1つ先
        dps[i + 1] = Math.min(dps[i] + as[i], dps[i + 1]);
        // 2つ先
        if (i !== n - 1) {
            dps[i + 2] = Math.min(dps[i] + bs[i], dps[i + 2]);
        }
    }
    console.log(dps);
};
mainTessokuA16();
//# sourceMappingURL=main.js.map