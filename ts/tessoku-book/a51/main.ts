
const mainTessokuA51 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const q = Number(stdins[0]);
//	const [n, m] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
//	let as = [];
	const stacks: string[] = [];
	for(let i = 0; i < q; i++) {
		const queries = stdins[i + 1].split(" ").map((x: string) => x.trim());

		if(queries[0] === '1') {
			const x: string = queries[1].trim();
			stacks.push(x)
		} else if(queries[0] === '2') {
			console.log(stacks[stacks.length - 1]);
		} else {
			stacks.pop();
		}
	}

}

mainTessokuA51();
