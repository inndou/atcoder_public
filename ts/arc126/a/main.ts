
const mainArc126a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const t = stdins[0];

	for(let i = 1; i <= t; i++) {
		let [n2, n3, n4] = stdins[i].split(" ").map((x: string) => parseInt(x));

		let ans = 0;
		let isExist = true;
		while (isExist) {
			isExist = false;
			if(Math.floor(n4 / 1) >= 1 && Math.floor(n3 / 2) >= 1) {
				const mag = Math.min(Math.floor(n4 / 1), Math.floor(n3 / 2));
				n4 -= mag;
				n3 -= 2 * mag;
				isExist = true;
				ans += mag;
			} else if(Math.floor(n3 / 2) >= 1 && Math.floor(n2 / 2) >= 1) {
				const mag = Math.min(Math.floor(n3 / 2), Math.floor(n2 / 2));
				n3 -= 2 * mag;
				n2 -= 2 * mag;
				isExist = true;
				ans += mag;
			} else if(Math.floor(n4 / 2) >= 1 && Math.floor(n2 / 1) >= 1) {
				const mag = Math.min(Math.floor(n4 / 2), Math.floor(n2 / 1));
				n4 -= 2 * mag;
				n2 -= mag;
				isExist = true;
				ans += mag;
			} else if(Math.floor(n4 / 1) >= 1 && Math.floor(n2 / 3) >= 1) {
				const mag = Math.min(Math.floor(n4 / 1), Math.floor(n2 / 3));
				n4 -= mag;
				n2 -= 3 * mag;
				isExist = true;
				ans += mag;
			} else if(Math.floor(n2 / 5) >= 1) {
				const mag = Math.floor(n2 / 5);
				n2 -= 5 * mag;
				isExist = true;
				ans += mag;
			}
		}
		console.log(ans);
	}
}

mainArc126a();
