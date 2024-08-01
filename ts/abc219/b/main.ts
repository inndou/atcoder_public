
const mainAbc219b = () => {
	const n = require("fs").readFileSync("/dev/stdin", "utf8");
	// const n = "mari\n" +
	// 	"to\n" +
	// 	"zzo\n" +
	// 	"1321"
	const sts = n.trim().split("\n");

	const t = sts.pop();
	if (typeof t !== "undefined") {
		const ts = [...t];
		let ans = "";
		ts.forEach(x => ans += sts[Number(x) - 1]);
		console.log(ans)
	}
}


main();
