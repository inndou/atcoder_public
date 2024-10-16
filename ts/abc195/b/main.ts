
const mainAbc195b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const [a, b, w_tmp] = stdin.split(" ").map((x: string) => parseInt(x))

	const w = w_tmp * 1000;

	let isSuccess = false;
	for(let i = 0; i <= 1000000; i++){
		if(i == 1000) {
			let hoge = ""
		}
		if(i * a <= w && w <= i * b) {
			isSuccess = true;
			break;
		}
	}
	if(!isSuccess) {
		console.log("UNSATISFIABLE");
		return;
	}

	// 左端
	let max;
	if(w % a == 0) {
		max = Math.floor(w / a);
	} else {
		max = Math.floor(w / a);
	}

	// 右端
	let min;
	if(w % b == 0) {
		min = Math.floor(w / b);
	} else {
		min = Math.floor(w / b) + 1;
	}
	console.log(min, max)
}

mainAbc195b();
