
const mainAbc190c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, m] = stdins[0].split(" ").map(Number);
	const abs = [];
	for(let i = 1; i <= m; i++){
		const [a, b] = stdins[i].split(" ").map(Number);
		abs.push([a, b])
	}

	const k = Number(stdins[m + 1]);

	const cds: Record<number, number[]> = [];
	let count = 0;
	for(let i = 2 + m; i <= 1 + m + k; i++){
		const [c, d] = stdins[i].split(" ").map(Number);
		cds[count] = [c, d]
		count++;
	}

	let ansMax = Number.MIN_SAFE_INTEGER;
	for(let i = 0; i < (1 << k); i++) {
		let ans = 0;
		const ballInDishes = Array(n).fill(false);

		// ボール置き
		for(const key in cds) {
			const [c, d] = cds[key];

			// ビットの条件
			if(((i >> Number(key)) & 1) === 1) {
				ballInDishes[d - 1] = true;
			} else {
				ballInDishes[c - 1] = true;
			}
		}

		// 条件判定
		for(const ab_values of abs) {
			const [a, b] = ab_values;
			if(ballInDishes[a - 1] === true && ballInDishes[b - 1] === true) {
				ans++;
			}
		}
		ansMax = Math.max(ansMax, ans);
	}
	console.log(ansMax)
}

mainAbc190c();
