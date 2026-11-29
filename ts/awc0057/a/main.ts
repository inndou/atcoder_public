
const mainAwc0057a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, x] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	let ans =  x;
	for(let i = 0; i < n; i++) {
		// console.log(ans.toString(2))
		if(typeof as[i - 1] !== "undefined" && typeof as[i + 1] !== "undefined") {
			if(as[i - 1] === as[i + 1])  {
				if(as[i - 1] === as[i]) {
					ans = ans ^ as[i];
				} else {
				}
			}  else {
				ans = ans ^ as[i];
			}
		} else {
			ans = ans ^ as[i];
		}
		// console.log(ans)
		// console.log(ans.toString(2))
		// console.log("\n");
	}
	console.log(ans)

}

mainAwc0057a();


