
const mainTessokuA45 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	// const n = Number(stdins[0]);
	const [n, c] = stdins[0].split(" ");
	const as = [...stdins[1].trim()]
	let ans = 0;
	for(let i = 0; i < Number(n); i++) {
		const a = as[i];
		if(a == "W") ans += 0;
		if(a == "B") ans += 1;
		if(a == "R") ans += 2;
	}
	if(
		(ans % 3 == 0 && c == 'W')
		|| (ans % 3 == 1 && c == 'B')
		|| (ans % 3 == 2 && c == 'R')
	) {
		console.log("Yes");
	} else {
		console.log("No");
	}
}

mainTessokuA45();
