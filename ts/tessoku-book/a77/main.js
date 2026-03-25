function canCut(as, minLength, cutCntMax) {
    let sum = 0;
    let canCut = true;
    let cutCnt = 0;
    for (let i = 0; i < as.length; i++) {
        // 単独でminLength より大きいのものがある場合
        const a = as[i];
        if (a > minLength) {
            canCut = false;
            continue;
        }
        // 結合してminLength より大きいのものがある場合
        if (sum + a > minLength) {
            cutCnt++;
            sum = 0;
            continue;
        }
        sum++;
    }
    if (cutCnt > cutCntMax) {
        canCut = false;
    }
    return canCut;
}
const mainTessokuA77 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, l] = stdins[0].trim().split(" ").map(Number);
    const k = Number(stdins[1].trim());
    const as = stdins[2].trim().split(" ").map(Number);
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
    // console.log(canCut(as, 1, k))
    // console.log(canCut(as, 2, k))
    // console.log(canCut(as, 3, k))
    // console.log(canCut(as, 4, k))
    // console.log(canCut(as, 5, k))
    // console.log(canCut(as, 6, k))
    // console.log(canCut(as, 7, k))
    // console.log(canCut(as, 8, k))
    // console.log(canCut(as, 9, k))
    // console.log(canCut(as, 10, k))
    // console.log(canCut(as, 11, k))
    // console.log(canCut(as, 12, k))
    console.log(canCut(as, 13, k));
    // console.log(canCut(as, 14, k))
    // console.log(canCut(as, 15, k))
};
mainTessokuA77();
//# sourceMappingURL=main.js.map