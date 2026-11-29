
const mainAwc0073b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const arr = [];
	for(let i = 0; i < n; i++) {
		const [f, b] = stdins[i + 1].trim().split(" ").map(Number);
		arr.push([f, b, f - b])
	}
	arr.sort((x, y) => x[2]- y[2])
	let kCount = 0;
	let ans = 0;
	for(let i = 0; i < n; i++) {
		if(kCount < k) {
			ans += arr[i][1]
		} else {
			ans += arr[i][0]
		}
		kCount++;
	}

	console.log(ans)
}

mainAwc0073b();
