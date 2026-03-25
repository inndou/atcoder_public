
function bisectLeftTessokuA24(array: number[], target: number): number {
	let ok = -1;
	let ng = array.length;
	while(ng - ok > 1) {
		const mid = Math.floor((ng + ok) / 2);
		if(array[mid] < target) {
			ok = mid;
		} else {
			ng = mid;
		}
	}
	return ok + 1;
}

const mainTessokuA24 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(Number);
//	let as = [];
//	for(let i = 0; i < n; i++) {
//		as.push(stdins[i].trim().split(" "));
//	}

	const dps: number[] = [];
	const lisPos: number[] = [];
	let length = 0;
	for(let i = 0; i < n; i ++) {
		const a = as[i];
		const pos = bisectLeftTessokuA24(dps, as[i])
		lisPos[i] = pos;

		if(length < pos) {
			dps.push(a);
			length ++
		} else {
			dps[pos] = a;
		}
	}
	console.log(dps)
	console.log(lisPos)
	console.log(dps.length)
}


mainTessokuA24();
