
const mainAbc218b = () => {
	const n = require("fs").readFileSync("/dev/stdin", "utf8");

	const alps = [...'abcdefghijklmnopqrstuvwxyz']
	const ns = n.split(" ").map(Number);
	const ans = ns.map((n: number) => alps[n - 1]).join("");
	console.log(ans);
}

main();
