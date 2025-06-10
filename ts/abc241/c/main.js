function search(i, j, value, maps) {
    const char = maps[i][j];
    if (j <= 5) {
        if (char === "#")
            value.seq++;
        if (value.seq >= 4) {
            console.log("Yes");
            return true;
        }
        return false;
    }
    if (maps[i][j] === "#")
        value.seq++;
    if (maps[i][j - 6] === "#")
        value.seq--;
    if (value.seq >= 4) {
        console.log("Yes");
        return true;
    }
    return false;
}
const mainAbc241c = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const n = Number(stdins[0].trim());
    //	const [n, m] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    const maps = stdins.slice(1, n + 1).map((stdin) => {
        return stdin.trim().split("");
    });
    // console.log(maps)
    // // 横
    // for(let i = 0; i < n; i++) {
    // 	let value = {seq: 0};
    // 	for(let j = 0; j < n; j++) {
    // 		const result = search(i, j, value, maps);
    // 		if(result) return;
    // 	}
    // }
    // 縦
    for (let i = 0; i < n; i++) {
        let value = { seq: 0 };
        for (let j = 0; j < n; j++) {
            if (i === 8) {
                const hoge = '';
            }
            const result = search(j, i, value, maps);
            if (result)
                return;
        }
    }
    // // 左上から
    // for(let i = 0; i < n; i++) {
    // 	let value = {seq: 0};
    // 	for(let j = 0; j < n; j++) {
    // 		if(i + j >= n) continue;
    // 		const result = search(i + j, j, value, maps);
    // 		if(result) return;
    // 	}
    // }
    // // 右上から
    // for(let i = 0; i < n; i++) {
    // 	let value = {seq: 0};
    // 	for(let j = 0; j < n; j++) {
    // 		if(i - j < 0) continue;
    // 		const result = search(i - j, j, value, maps);
    // 		if(result) return;
    // 	}
    // }
    console.log("No");
};
mainAbc241c();
//# sourceMappingURL=main.js.map