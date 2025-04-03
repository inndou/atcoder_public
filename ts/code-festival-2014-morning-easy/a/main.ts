
const mainCodeFes2014a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const [n, aTmp] = stdin.split("\n");

	const [...as] = aTmp.split(" ").map((x: string): number => parseInt(x, 10));

	console.log((as[n - 1] - as[0]) / (n - 1));
}

mainCodeFes2014a();
