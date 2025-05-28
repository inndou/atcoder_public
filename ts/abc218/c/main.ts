
function rotate90(height: number, width: number, array: string[][]): string[][] {
	let results: string[][] = Array.from({length: width}, () => Array(height).fill(''));
	for(let i = 0; i < height; i++) {
		for(let j = 0; j < width; j++) {
			results[i][j] = array[height - j - 1][i];
		}
	}

	return results;
}

function normalize(n: number, array: string[][]): Record<number, Record<number, boolean>> {
	let iMin = Number.MAX_SAFE_INTEGER;
	let jMin = Number.MAX_SAFE_INTEGER;
	for(let i = 0; i < n; i++) {
		for (let j = 0; j < n; j++) {
			if(array[i][j] === "#") {
				iMin = Math.min(iMin, i);
				jMin = Math.min(jMin, j);
			}
		}
	}

	const results: Record<number, Record<number, boolean>> = {};
	for(let i = 0; i < n; i++) {
		for(let j = 0; j < n; j++) {
			if(array[i][j] === "#") {
				if (typeof results[i - iMin] === "undefined") {
					results[i - iMin] = {};
				}
				results[i - iMin][j - jMin] = true;
			}
		}
	}
	return results;
}

const mainAbc218c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
	const ss = stdins.slice(1, n + 1).map((stdin: string) => {
		return stdin.trim().split("");
	});
	const ts = stdins.slice(n + 1, 2 * n + 1).map((stdin: string) => {
		return stdin.trim().split("");
	});

	let rotatedTs : string[][] = ts;
	loop: for(let i = 0; i < 4; i++) {
		if(i !== 0) rotatedTs = rotate90(n, n, rotatedTs)

		const normalizedSs = normalize(n, ss);
		// console.log(normalizedSs);
		// console.log(rotatedTs);
		const normalizedTs = normalize(n, rotatedTs);
		// console.log(normalizedTs);

		for (const [keyTmp, values] of Object.entries(normalizedSs)) {
			const key1: number = Number(keyTmp);
			for (const [keyTmp, bool] of Object.entries(values)) {
				const key2: number = Number(keyTmp);
				if (
					typeof normalizedTs[key1] === "undefined"
					|| typeof normalizedTs[key1][key2] === "undefined"
				) {
					continue loop;
				}
			}
		}
		for (const [keyTmp, values] of Object.entries(normalizedTs)) {
			const key1: number = Number(keyTmp);
			for (const [keyTmp, bool] of Object.entries(values)) {
				const key2: number = Number(keyTmp);
				if (
					typeof normalizedSs[key1] === "undefined"
					|| typeof normalizedSs[key1][key2] === "undefined"
				) {
					continue loop;
				}
			}
		}
		console.log("Yes")
		return;
	}
	console.log("No")
}

mainAbc218c();
