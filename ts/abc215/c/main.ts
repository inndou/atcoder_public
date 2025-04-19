
function generateAllPermutations(s: string): string[] {
	// 再起完了条件
	if(s.length <= 1) {
		return [s];
	}

	let permutationSet: Set<string> = new Set();
	// let permutations: string[] = [];
	for(let i = 0; i < s.length; i++ ) {
		const sPrefix = s.substring(0, i);
		const sSuffix	 = s.substring(i + 1);

		const permutationTmps = generateAllPermutations(sPrefix + sSuffix);
		for(let permutationTmp of permutationTmps) {
			permutationSet.add(s[i] + permutationTmp)
		}
	}

	return [...permutationSet];
}


const mainTessokuAbc215 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [s, k] = stdins[0].trim().split(" ");

	const permutations = generateAllPermutations(s);
	permutations.sort()
	console.log(permutations[k - 1])

//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

}

mainTessokuAbc215();
