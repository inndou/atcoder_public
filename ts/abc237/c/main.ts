
const mainAbc237c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const s = stdins[0].trim();
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	// const aSuffix = s.match(/a*$/);
	// const aSuffixLen = aSuffix[0].length
	let aPrefixLen = 0;
	for(let i = 0; i < s.length; i++) {
		if(s[i] === "a") {
			aPrefixLen++;
		} else {
			break;
		}
	}
	// const aPrefix = s.match(/^a*/);
	// const aPrefixLen = aPrefix[0].length
	let aSuffixLen = 0;
	for(let i = s.length - 1; i >= 0; i--) {
		if(s[i] === "a") {
			aSuffixLen++;
		} else {
			break;
		}
	}
	if(aSuffixLen === aPrefixLen) {
		if(s === [...s].reverse().join("")){
			console.log("Yes");
		} else {
			console.log("No");
		}
	} else if(aSuffixLen > aPrefixLen) {
		const s_tmp = "a".repeat(aSuffixLen - aPrefixLen) + s
		if(s_tmp === [...s_tmp].reverse().join("")){
			console.log("Yes");
		} else {
			console.log("No");
		}
	} else {
		console.log("No");
	}
}

mainAbc237c();
