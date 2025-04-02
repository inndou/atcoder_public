
const mainAgc039a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const s: string = stdins[0];
	const k = Number(stdins[1]);

	let charStart = s[0];
	let countStart = 1;
	for(let i = 1; i < s.length; i++) {
		let char = s[i];
		if(char === charStart) {
			countStart++;
		} else {
			break;
		}
	}

	let charEnd = s[0];
	let countEnd = 1;
	for(let i = 1; i < s.length; i++) {
		let char = s[i];
		if(char === charEnd) {
			countEnd++;
		} else {
			break;
		}
	}

	// 切りがいいとコリで区切る
	let ans = 0;
	let targetTop = '';
	let targetMiddle = ''
	let targetBottom = ''
	if(countEnd === s.length) {
		ans = Math.floor(s.length * k / 2);
	} else if(charStart === charEnd) {
		targetTop = s.slice(0, countStart);
		targetMiddle = s.slice(countStart) + s.slice(0, countEnd);
		targetBottom = s.slice(countEnd);

		ans = countChangeNumber(targetTop)
			+ countChangeNumber(targetMiddle) * (k - 1)
			+ countChangeNumber(targetBottom);

	} else {
		targetMiddle = s;
		ans = countChangeNumber(targetMiddle) * k;
	}

	// console.log(targetTop);
	// console.log(targetMiddle);
	// console.log(targetBottom);
	console.log(ans);


}

mainAgc039a();

function countChangeNumber(term: string): number {
	let changeNumber = 0
	let charPre = '';
	for (let i = 0; i < term.length; i++) {
		if (charPre === term[i]) {
			changeNumber++;
			charPre = ''; // 次は必ずok
		} else {
			charPre = term[i];
		}
	}
	return changeNumber;
}

