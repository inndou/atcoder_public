
const mainAbc060a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();

	const stdins = stdin.split("\n");
	const [n, T] = stdins[0].split(" ").map(((x: string) => parseInt(x)));
	const [...ts] = stdins[1].split(" ").map((x: string) => parseInt(x));

	// console.log(n)
	// console.log(T)
	// console.log(ts)
	let minus = 0;
	for(let i = 0; i < n - 1; i++){
		const diff = ts[i + 1] - ts[i];
		if(diff < T) {
			minus += T - diff;
		}
	}

	console.log(T * n - minus);
}

mainAbc060a();
