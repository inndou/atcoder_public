
const mainTessokuA41 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0]);
	const s = stdins[1].trim();
//	const [n, m] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
//	let as = [];
//	for(let i = 0; i < n; i++) {
//		as.push(stdins[0].split(" "));
//	}

	// console.log(s)

	// 連調圧縮
	let j = 0;
	const dists = [];
	for(let i = 0; i < n;){
		j = i;
		let cnt = 0;
		while(j < n && s[i] === s[j]) {
			j++;
			cnt++;
		}
		dists.push(cnt)

		i = j;
	}
	const max = dists.reduce((x: number, y: number) => Math.max(x, y));
	if(max >= 3) {
		console.log("Yes")
	} else {
		console.log("No")
	}

}

mainTessokuA41();


// 	let canPaint = false;
// 	for(let i = 2; i < n; i ++){
// 		const char_cur = s[i]
// 		const char_pre1 = s[i - 1]
// 		const char_pre2 = s[i - 2]
// 		if(
// 			char_cur === char_pre1
// 			&& char_cur === char_pre2
// 		) {
// 			canPaint = true;
// 			break
// 		}
// 	}
//
// 	if(canPaint) {
// 		console.log('Yes');
// 	} else {
// 		console.log('No');
// 	}
// }

