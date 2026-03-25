const mainTessokuA60 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const n = Number(stdins[0].trim());
    //	const [n, m] = stdins[0].trim().split(" ").map(Number);
    const as = stdins[1].trim().split(" ").map(Number);
    const stacks = [];
    for (let i = 0; i < n; i++) {
        const a = as[i];
        let j = stacks.length - 1;
        while (stacks.length > 0 && stacks[j][1] < a) {
            stacks.pop();
            j++;
        }
        if (stacks.length === 0) {
            console.log(-1);
        }
        else {
            console.log(stacks[stacks.length - 1][0] + 1);
        }
        stacks.push([i, a]);
    }
};
mainTessokuA60();
//# sourceMappingURL=main.js.map