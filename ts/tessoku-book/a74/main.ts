
function inversionNumber(array: number[]): number{
	let num = 0;
	for(let i = 0; i < array.length; i++) {
		for(let j = i; j < array.length; j++) {
			if(array[i] > array[j]) {
				[array[i], array[j]] = [array[j], array[i]];
				num++;
			}
		}
	}
	return num;
}
const mainTessokuA74 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const xs:number[] = [];
	const ys:number[] = [];
	for(let y = 0; y < n; y++) {
		const ps = stdins[y + 1].trim().split(" ").map(Number);
		ps.forEach((p: number, x: number) => {
			if(p !== 0) {
				xs[x] = p
				ys[y] = p
			}
		});
	}

	console.log(inversionNumber(xs) + inversionNumber(ys))
	//
	// console.log(xs)
	// console.log(ys)

}


mainTessokuA74();
