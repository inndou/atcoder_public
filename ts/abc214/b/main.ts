
const main = () => {
	const st = require("fs").readFileSync("/dev/stdin", "utf8");
	// const st = "1 0";
	const [s, t] = st.split(" ").map((x: string) => parseInt(x));

	let ans = 0;
	for(let a = 0; a <= s; a++) {
		for(let b = 0; b <= s; b++) {
			for(let c = 0; c <= s; c++) {
				if(a + b + c <= s && a * b * c <= t) {
					ans++
				}
			}
		}
	}
	console.log(ans);
}

main();
