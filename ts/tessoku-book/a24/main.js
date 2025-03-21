const mainTessokuA24 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const n = Number(stdins[0].trim());
    //	const [n, m] = stdins[0].trim().split(" ").map(Number);
    const as = stdins[1].trim().split(" ").map(Number);
    //	let as = [];
    //	for(let i = 0; i < n; i++) {
    //		as.push(stdins[i].trim().split(" "));
    //	}
    const tails = [];
    const dps = [];
    let len = 0;
    for (let i = 0; i < n; i++) {
        let ok = -1;
        let ng = tails.length;
        while (ng - ok > 1) {
            const mid = Math.floor((ok + ng) / 2);
            if (tails[mid] < as[i]) {
                ok = mid;
            }
            else {
                ng = mid;
            }
        }
        ok++;
        const pos = ok; // 二分探索(tails)
        dps[i] = pos;
        if (dps[i] >= len) {
            len++;
            tails.push(as[i]);
        }
        else {
            tails[pos] = as[i];
        }
    }
    const hoge = '';
};
mainTessokuA24();
//# sourceMappingURL=main.js.map