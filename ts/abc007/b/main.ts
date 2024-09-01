
const main = () => {
	const s = require("fs").readFileSync("/dev/stdin", "utf8").trim();

	if(s.length === 1 && s === "a") {
		console.log(-1);
	} else {
		console.log("a");
	}
}

main();
