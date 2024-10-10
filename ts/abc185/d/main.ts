
const mainAbc185d = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, m] = stdins[0].split(" ").map((x: string) => parseInt(x));

	if(m === 0) {
		console.log(1)
		return;
	}

	const as: number[] = stdins[1].split(" ").map((x: string) => parseInt(x));

	// 並び替え
	as.sort((x, y) => x - y);

	// 幅の最小値を求める
	let length_min = Number.MAX_SAFE_INTEGER;
	let a_prev = 0;
	for(const a of [0, ...as, 13])  {
		if(a - 1 - a_prev >= 1) {
			length_min = Math.min(length_min, a - 1 - a_prev);
		}
		a_prev = a;
	}

	if(length_min === Number.MAX_SAFE_INTEGER) {
		console.log(0)
		return;
	}

	let ans = 0;
	a_prev = 0;
	for(const a of as)  {
		if(Math.floor((a - 1 - a_prev) % length_min) == 0) {
			ans += Math.floor((a - 1 - a_prev) / length_min);
		} else {
			ans += Math.floor((a - 1 - a_prev) / length_min) + 1;
		}
		a_prev = a;
	}

	if(Math.floor((n  - a_prev) % length_min) == 0) {
		ans += Math.floor((n - a_prev) / length_min);
	} else {
		ans += Math.floor((n - 1 - a_prev) / length_min) + 1;
	}

	console.log(ans)
}

mainAbc185d();
