
const mainTessokuA42 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0]);
	const [n, k] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
	let abs = [];
	for(let i = 0; i < n; i++) {
		abs.push(stdins[i + 1].split(" ").map(Number));
	}

	let ans_max = Number.MIN_SAFE_INTEGER;
	for(let a_min = 0; a_min < 100; a_min++) {
		for(let b_min = 0; b_min < 100; b_min++) {
			let ans = 0;
			for(let i = 0; i < n; i++) {
				const [a, b] = abs[i];
				if(
					a_min <= a && a <= k + a_min
					&& b_min <= b && b <= k + b_min
				) {
					ans++;
				}
			}
			ans_max = Math.max(ans_max, ans);
		}
	}

	console.log(ans_max);
}

mainTessokuA42();
