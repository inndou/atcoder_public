
const mainAbc236c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const ss = stdins[1].trim().split(" ");
	const ts = stdins[2].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const t_set = new Set();
	ts.forEach((t: string) => {
		t_set.add(t);
	});

	ss.forEach((s: string) => {
		if(t_set.has(s)) {
			console.log('Yes');
			return;
		}
		console.log('No');
	});
}

mainAbc236c();
