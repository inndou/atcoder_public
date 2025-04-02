
const agc040a = () => {
	const s = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const ss = [...s];
	const s_length = s.length;
	// console.log(ss)

	const gaps = Array(s_length + 1).fill(-1);
	let count = 0;
	for(let i = 0; i < s_length; i++) {
		if(ss[i] == "<") {
			count++;
			gaps[i + 1] = Math.max(gaps[i], count);
		} else {
			count = 0;
		}
	}

	count = 0;
	for(let i = s_length; i >= 0; i--) {
		if(ss[i] == ">") {
			count++;
			gaps[i] = Math.max(gaps[i], count);
		} else {
			count = 0;
		}
	}

	for(let i = 0; i <= s_length; i++) {
		if(gaps[i] == -1) {
			gaps[i] = 0;
		}
	}

	console.log(gaps.reduce((x, y) => x + y))
	// console.log(gaps);
}

agc040a();
