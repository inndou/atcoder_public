
const mainAbc240d = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const stacks: number[][] = [];
	let length = 0;
	for(let a of as) {
		if (
			typeof stacks[stacks.length - 1] !== "undefined"
			&& stacks[stacks.length - 1][0] === a
		) {
			const values = stacks.pop();
			if (typeof values === "undefined") {
				throw new Error("value is invalid.");
			}

			let [aPre, cnt] = values;
			length -= cnt;
			if (cnt === a - 1) {
				// そのまま削除
			} else {
				// 1追加して戻す
				stacks.push([a, cnt + 1]);
				length += cnt + 1;
			}
		} else {
			// 新たに追加
			stacks.push([a, 1]);
			length++;
		}
		// console.log(stacks);
		console.log(length)
	}

}

mainAbc240d();
