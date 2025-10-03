const mainTessokuA57 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, q] = stdins[0].trim().split(" ").map(Number);
    const as = stdins[1].trim().split(" ");
    for (let i = 0; i < as.length; i++) {
        as[i] = as[i] - 1;
    }
    //	let as = [];
    const LEVEL = 30;
    const doubles = Array.from({ length: LEVEL + 1 }, () => Array(as.length).fill(0));
    doubles[0] = as;
    for (let i = 1; i <= LEVEL; i++) {
        for (let j = 0; j < as.length; j++) {
            doubles[i][j] = doubles[i - 1][doubles[i - 1][j]];
        }
    }
    // console.log(stdins)
    console.log(doubles[0]);
    console.log(doubles[1]);
    console.log(doubles[2]);
    console.log(doubles[3]);
    console.log(doubles[4]);
    for (let i = 0; i < q; i++) {
        const [x, y] = stdins[2 + i].trim().split(" ").map(Number);
        const bit = y.toString(2);
        console.log(bit);
        // let pos = x - 1;
        let pos = x - 1;
        // for(let j = bit.length - 1; j >= 0; j--) {
        for (let j = 0; j < bit.length - 1; j++) {
            if (bit[j] === '1') {
                pos = doubles[j][pos];
            }
        }
        console.log(pos + 1);
    }
    // console.log(doubles[0])
    // console.log(doubles[1])
    // console.log(doubles[2])
    // const LEVEL = 30;
    //
    // const dps: number[][] = Array.from({length: LEVEL + 1}, () => [])
    // dps[0] = []
    // for(let i = 0; i < n; i++) {
    // 	dps[0][i] = as[i] - 1;
    // }
    //
    // for(let i = 1; i <= LEVEL; i++) {
    // 	for(let j = 0; j < n; j++) {
    // 		dps[i][j] = dps[i - 1][dps[i - 1][j]]
    // 	}
    // }
    //
    //
    // for(let i = 0; i < q; i++) {
    // 	const [x, y] = stdins[i + 2].trim().split(" ").map(Number);
    // 	let pos = x - 1;
    // 	for(let j = 0; j <= LEVEL; j++) {
    // 		// if((y & (1 << j)) > 0) {
    // 		if(((y >> j) & 1) == 1) {
    // 			pos = dps[j][pos];
    // 		}
    // 	}
    // 	console.log(pos + 1);
    // }
    //
};
mainTessokuA57();
//# sourceMappingURL=main.js.map