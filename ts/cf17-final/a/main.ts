
const mainCf17Finala = () => {
	const s = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	if (/^A?KIHA?BA?(RA?)$/.test(s)) {
		console.log("YES");
	} else {
		console.log("NO");
	}
}

mainCf17Finala();
