
const mainArc156a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const t = Number(stdins[0]);

	for(let i = 0; i < t; i++) {
		const n = Number(stdins[2 * i + 1]);
		const ss: string[] = [...stdins[2 * i + 2]];

		// console.log(n)
		// console.log(ss);
		let count = 0



		for(const s of ss) {
			if(s === "1") {
				count++;
			}
		}

		if(count === 2) {
			if (
				stdins[2 * i + 2] === "110"
				|| stdins[2 * i + 2] === "011"
			) {
				console.log("-1");
				continue;
			} else if (stdins[2 * i + 2] === "0110") {
				console.log("3");
				continue;
			} else if (stdins[2 * i + 2].includes('11')) {
				console.log("2");
				continue;
			}
		}

		if(count % 2 === 0) {
			console.log(Math.floor(count / 2));
		} else {
			console.log("-1");
		}
	}
}

mainArc156a();
