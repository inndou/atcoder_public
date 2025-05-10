const mainAbc229c = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, w] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    const as = stdins.slice(1, n + 1).map((stdin) => {
        return stdin.trim().split(" ").map(Number);
    });
    as.sort((x, y) => { return y[0] - x[0]; });
    let tasteSum = 0;
    let weightSum = 0;
    for (let i = 0; i < n; i++) {
        const [taste, weight] = as[i];
        if (weightSum + weight < w) { // ok
            tasteSum += taste * weight;
            weightSum += weight;
        }
        else {
            const weightRemain = w - weightSum - weight;
            tasteSum += taste * weightRemain;
            break;
        }
    }
    console.log(tasteSum);
};
mainAbc229c();
//# sourceMappingURL=main.js.map