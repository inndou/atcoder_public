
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

const mainAbc232c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
	const abDists: Record<number, number[]> = {};
	const abs = stdins.slice(1, m + 1).map((stdin: string) => {
		const [a, b] = stdin.trim().split(" ").map(Number);
		abDists[a] ??= [];
		abDists[a].push(b)
		abDists[b] ??= [];
		abDists[b].push(a)
		return [a, b]
	});
	const cdDists: Record<number, Record<number, boolean>> = {};
	const cds = stdins.slice(m + 1, 2 * m + 1).map((stdin: string) => {
		const [c, d] = stdin.trim().split(" ").map(Number);
		cdDists[c] ??= [];
		cdDists[c][d] = true;
		cdDists[d] ??= [];
		cdDists[d][c] = true;
		return [c, d]
	});

	const s = [...Array(n).keys()].map(x => x + 1).join("")
	const permutations = generateAllPermutations(s);

	for(let i = 0; i < permutations.length; i++) {
		const permutation = permutations[i];
		const changes = [...permutation]
		if(permutation === '3214') {
			const hoge = '';
		}
		let isMatch = true;
		for(const [a, bs] of Object.entries(abDists)) {
			const aNum = Number(a);
			for(const b of bs) {
				// abのcdへの変換
				const c = Number(changes[aNum - 1]);
				const d = Number(changes[b - 1]);
				if(
					typeof cdDists[c] === "undefined"
					|| typeof cdDists[c][d] === "undefined"
				) {
					isMatch = false;
				}

			}
		}
		if(isMatch) {
			console.log('Yes');
			return;
		}
	}

	console.log('No');
}




mainAbc232c();
