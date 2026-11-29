
const mainAwc0056c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let j = 0;
	let sum = 0;
	let ans = Number.MIN_SAFE_INTEGER;
	for(let i = 0; i < n; i ++) {
		while(j < n && sum < k) {
			ans = Math.max(ans, j - i)

			sum+= as[j];
			j++;
		}

		if(j === n && sum < k) {
			ans = Math.max(ans, j - i)
		}

		if(j === i) {
			j++;
		} else {
			sum -= as[i];
		}

	}

	console.log(ans);
}

mainAwc0056c();
