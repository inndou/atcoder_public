
function generateAllPermutationsAbc221c(text: string): string[] {
	if(text.length === 1) {
		return [text];
	}

	let AllPermutations: string[] = [];
	for(let i = 0; i < text.length; i++) {
		const char = text[i];
		const rest = text.slice(0, i) + text.slice(i + 1);

		let permutations = generateAllPermutationsAbc221c(rest);
		permutations = permutations.map(x => {
			return char + x;
		});

		AllPermutations = [...AllPermutations, ...permutations];
	}

	return AllPermutations;
}


const mainAbc221c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = stdins[0].trim();
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const allPermutations = generateAllPermutationsAbc221c(n);
	let ans = Number.MIN_SAFE_INTEGER;
	allPermutations.forEach(permutation => {
		for (let i = 1; i < permutation.length; i++) {
			const prefix = permutation.slice(0, i)
			const suffix = permutation.slice(i)
			if(prefix.startsWith("0") || suffix.startsWith("0")) {
				continue;
			}
			ans = Math.max(ans, Number(prefix) * Number(suffix));
		}
	})
	// console.log(allPermutations)
	console.log(ans);



}

mainAbc221c();
