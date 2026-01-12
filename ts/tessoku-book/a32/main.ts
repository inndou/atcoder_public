
const mainTessokuA32 = () => {
	const stdins = require("fs").readFileSync("/dev/stdin", "utf-8").trim().split("\n")
	const [n, a, b] = stdins[0].split(" ").map(Number);

	const dps = Array(n + 1).fill(false);
	for(let i = 0; i <= n; i++) {
		dps[i] = false;
		if(i >= a) {
			if(dps[i - a] === false) {
				dps[i] = true;
			}
		}
		if(i >= b) {
			if(dps[i - b] === false) {
				dps[i] = true;
			}
		}
	}
	if(dps[n]) {
		console.log('First');
	} else {
		console.log('Second');
	}
	// console.log(dps)

}

mainTessokuA32();
