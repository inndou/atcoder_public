
const mainTessokuA31 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0]);
//	const [n, m] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
//	let as = [];
//	for(let i = 0; i < n; i++) {
//		as.push(stdins[0].split(" "));
//	}
	let ans = Math.floor(n / 3) + Math.floor(n / 5) - Math.floor(n / 15)
	console.log(ans)




// 	console.log(Math.floor(n / 3) + Math.floor(n / 5) - Math.floor(n / 15));

}

mainTessokuA31();
