const mainTessokuA53 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const n = Number(stdins[0].trim());
    for (let i = 0; i < n; i++) {
        console.log(stdins[i + 1]);
        const queries = stdins[i + 1].trim().spit(" ").map(Number);
        // if(queries[0] == 1) {
        // 	const x = queries[1];
        // 	console.log(x);
        // } else {
        //
        // }
    }
};
mainTessokuA53();
//# sourceMappingURL=main.js.map