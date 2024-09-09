
const mainAbc010b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const [nTmp, a] = stdin.split("\n")
	const n = parseInt(nTmp);
	const as = a.split(" ").map((s: string) => parseInt(s));

	let ans = 0;
	for(const a of as) {
		if(a === 1) {
		} else if(a === 2) {
			ans += 1;
		} else if(a === 3) {
		} else if(a === 4) {
			ans += 1;
		} else if(a === 5) {
			ans += 2;
		} else if(a === 6) {
			ans += 3;
		} else if(a === 7) {
		} else if(a === 8) {
			ans += 1;
		} else if(a === 9) {

		}
	}

	console.log(ans);

}

mainAbc010b();
