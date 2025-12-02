const mainTessokuA60 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const n = Number(stdins[0].trim());
    //	const [n, m] = stdins[0].trim().split(" ").map(Number);
    const as = stdins[0].trim().split(" ").map(Number);
    //	let as = [];
    //	for(let i = 0; i < n; i++) {
    //		as.push(stdins[i].trim().split(" "));
    //	}
    const stacks = [];
    const anss = [];
    for (let iCur = 0; iCur < n; iCur++) {
        const aCur = as[iCur];
        if (stacks.length === 0) {
            stacks.push([iCur, aCur]);
            anss.push(-1);
        }
        else {
            let iPre = 0;
            let aPre = null;
            while (stacks.length > 0) {
                if (stacks[stacks.length - 1][1] < aCur) {
                    stacks.pop();
                }
                else {
                    [iPre, aPre] = stacks[stacks.length - 1];
                    break;
                }
            }
            stacks.push([iCur, aCur]);
            anss.push(iPre + 1);
        }
    }
    console.log(anss.join(" "));
};
mainTessokuA60();
//# sourceMappingURL=main.js.map