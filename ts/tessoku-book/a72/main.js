const mainTessokuA72 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [h, w, k] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    // 	const graphs = Array.from({length: h}, () => Array(w).fill('.'));
    const graphs = stdins.slice(1, h + 1).map((stdin) => {
        return [...stdin.trim()];
    });
    let ansMax = Number.MIN_SAFE_INTEGER;
    for (let i = 0; i < 1 << h; i++) {
        const blackNums = [];
        for (let j = 0; j < w; j++) {
            let blackNum = 0;
            for (let k = 0; k < h; k++) {
                if (((i >> k) & 1) == 1) {
                    blackNum++;
                }
                else if (graphs[k][j] === "#") {
                    blackNum++;
                }
            }
            blackNums[j] = blackNum;
        }
        blackNums.sort((x, y) => x - y);
        // count
        const columnNum = [...i.toString(2)].filter(x => x == "1").length;
        if (columnNum > k) { // 範囲外
            continue;
        }
        let ans = 0;
        for (let j = 0; j < w; j++) {
            if (j < k - columnNum) {
                ans += h;
            }
            else {
                ans += blackNums[j];
            }
        }
        ansMax = Math.max(ansMax, ans);
    }
    console.log(ansMax);
};
mainTessokuA72();
//# sourceMappingURL=main.js.map