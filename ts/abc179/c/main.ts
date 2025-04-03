
const mainAbc179c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const n = Number(stdin);

	let ans = 0;
	for(let a = 1; a < n; a++){
		for(let b = 1; b < n / a; b++){
			if(a * b < n ) {
				ans++;
			}
		}
	}

	console.log(ans);
}

mainAbc179c();
