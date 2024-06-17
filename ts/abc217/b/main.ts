
const main = () => {
	const n = require("fs").readFileSync("/dev/stdin", "utf8");
	let ss = n.split("\n");
	["ABC", "ARC", "AGC", "AHC"].forEach((x) => {
		if(!ss.includes(x)) {
			console.log(x);
			return;
		}
	});

}

main();
