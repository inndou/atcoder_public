
const mainCodeFes2015b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");

	const [n, m] = stdins[0];
	const [...as] = stdins[1].split(" ");

	const dists: Record<string, number> = {}
	for(const a of as) {
		dists[a] ??= 0;
		dists[a]++;
	}

	// maxが複数ある場合は考慮しなくてもok
	let sum = 0;
	let maxValue = Number.MIN_SAFE_INTEGER;
	let maxKey = "";
	for(const [key, value] of Object.entries(dists)) {
		if(value > maxValue) {
			maxValue = value;
			maxKey = key;
		}

		sum += value;
	}

	if(maxValue > (sum / 2)){
		console.log(maxKey);
	} else {
		console.log("?");
	}
}

mainCodeFes2015b();
