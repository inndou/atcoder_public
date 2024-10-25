
const mainKeyence2019b = () => {
	const s = require("fs").readFileSync("/dev/stdin", "utf8").trim();

	const keyence = "keyence"
	let count = 0;
	let splitChar = "";
	for(let i = 0; i < s.length; i++) {
		if(s[i] === keyence[count]) { // 一致
			count++;
		} else {
			if(splitChar !== "" && splitChar !== keyence[count]) {
				console.log("NO");
				return;
			} else {
				splitChar = keyence[count];
			}
		}
	}

	if(count !== keyence.length) {
		console.log("NO");
		return;
	}

	console.log("YES");
}

mainKeyence2019b();
