const printNum = (time, as) => {
    let result = 0;
    as.forEach(a => {
        result += Math.floor(time / a);
    });
    return result;
};
const mainTessokuB12 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, k] = stdins[0].trim().split(" ").map(Number);
    const as = stdins[1].trim().split(" ").map(Number);
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
    // for (let i of [...Array(10).keys()].map(x => x + 1)){
    // 	// console.log(i)
    // 	console.log(printNum(i, as));
    // }
    let ok = -1;
    let ng = 100;
    while (ng - ok > 1) {
        const mid = Math.floor((ng + ok) / 2);
        if (printNum(mid, as) < k) {
            ok = mid;
        }
        else {
            ng = mid;
        }
        console.log(mid, printNum(mid, as));
    }
    // console.log(printNum(4, as))
    // console.log(printNum(5, as))
    console.log(k);
    console.log(ok + 1 + 1);
};
mainTessokuB12();
//# sourceMappingURL=main.js.map