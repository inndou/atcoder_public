
const mainTessokuAbc219c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const x = stdins[0].trim();
	const n = Number(stdins[1].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const ss = stdins.slice(2, n + 2).map((stdin: string) => {
		return stdin.trim();
	});

	const x_inverseds: Record<string, number> = {};
	for(let i = 0; i < x.length; i++) {
		x_inverseds[x[i]] = i;
	}

	ss.sort((a: string, b: string) => {
		const max = Math.max(a.length, b.length);
		for(let i = 0; i < max; i++) {
			if(x_inverseds[a[i]] < x_inverseds[b[i]]) {
				return -1;
			} else if(x_inverseds[a[i]] > x_inverseds[b[i]]){
				return 1;
			}
		}

		return a.length - b.length;
	});

	console.log(ss.join("\n"));
}

mainTessokuAbc219c();
