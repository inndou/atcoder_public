
const bisectLeftTessokuA76 = (array: number[], target: number): number => {
	let ok = -1
	let ng = array.length
	while(ng - ok > 1) {
		const mid = Math.floor((ng + ok) / 2);
		if(array[mid] < target) {
			ok = mid;
		} else {
			ng = mid
		}
	}

	return ++ok;
}
const bisectRightTessokuA76 = (array: number[], target: number): number => {
	let ok = -1
	let ng = array.length
	while(ng - ok > 1) {
		const mid = Math.floor((ng + ok) / 2);
		if(array[mid] <= target) {
			ok = mid;
		} else {
			ng = mid
		}
	}

	return ++ok;
}

const mainTessokuA76 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, w, l, r] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const mod = 1_000_000_007

	let xs = stdins[1].trim().split(" ").map(Number);
	const dps = Array(n + 2).fill(0)
	dps[0] = 1
	xs = [0, ...xs, w]
	let startPos = 0;
	let startDist = 0;
	for(let i = 1; i <= n + 1; i++) {
		startPos = i - 1;
		startDist = xs[startPos];

		const leftPos = bisectLeftTessokuA76(xs, startDist + l);
		const rightPos = bisectRightTessokuA76(xs, startDist + r) - 1;

		for(let j = leftPos; j <= rightPos; j++) {
			dps[j] = (dps[j] + dps[i - 1]) % mod
		}
		// console.log(startDist + l, startDist + r)
		// console.log(leftPos, rightPos)
		// console.log(dps)
	}
	console.log(dps[n + 1])
}

mainTessokuA76();
