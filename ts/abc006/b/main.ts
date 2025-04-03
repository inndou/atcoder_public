
const mainAbc006b = () => {
	const n = parseInt(require("fs").readFileSync("/dev/stdin", "utf8").trim());

	const as: number[] = [];
	as[1] = 0;
	as[2] = 0;
	as[3] = 1;
	for(let i = 4; i <= n; i++) {
		as[i] = (as[i - 1] + as[i - 2] + as[i - 3]) % 10007;
	}

	console.log(as[n]);
}

mainAbc006b();

