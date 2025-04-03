
const mainAbc171b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = parseInt(stdins[0]);
	const as: number[] = stdins[1].split(" ").map((x: string) => parseInt(x));
	const q = parseInt(stdins[2]);


	const dists: Record<string, number> = {}
	for(const a of as) {
		dists[a] ??= 0;
		dists[a]++;
	}

	let ans = 0;
	for(const [key, value] of Object.entries(dists)) {
		ans += parseInt(key) * value;
	}

	for(let i = 0; i < q; i++) {
		const [b, c] = stdins[3 + i].split(" ").map((x: string) => parseInt(x));

		let moveAmount = 0;
		if(typeof dists[b] !== "undefined") {
			moveAmount = dists[b];
			ans -= b * moveAmount
			dists[b] = 0;
		}

		if(typeof dists[c] === "undefined") {
			dists[c] = moveAmount;
		} else {
			dists[c] += moveAmount;
		}
		ans += c * moveAmount

		console.log(ans)
	}
}

mainAbc171b();
