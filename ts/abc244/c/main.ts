
const mainAbc244c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());

	const ansMax = 2 * n  + 1;
	const ansCandidates = Array(ansMax).fill(true);

	let i = 1;
	while (true) {
		const x = Number(stdins[i].trim());

		if(x === 0) {
			return;
		}

		ansCandidates[x - 1] = false;

		for(const ansCandidate in ansCandidates) {
			if(ansCandidates[ansCandidate] === true) {
				console.log(ansCandidate + 1);
				ansCandidates[ansCandidate] = false;
				break;
			}
		}
		i++;
	}
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

}

mainAbc244c();
