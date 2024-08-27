
const mainAbc003a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8");
	const [s, t] = stdin.split("\n").map((x: string) => x.trim());

	const at_char = "atcoder";
	for (let i = 0; i < s.length; i++) {
		if(s[i] === '@') {
			if (!at_char.includes(t[i]) && t[i] !== '@') {
				console.log('You will lose')
				return;
			}
		} else if(t[i] === '@') {
			if (!at_char.includes(s[i]) && s[i] !== '@') {
				console.log('You will lose')
				return;
			}
		} else {
			if(s[i] !== t[i]) {
				console.log('You will lose')
				return;
			}
		}
	}

	console.log('You can win')
}

mainAbc003a();
