
const mainArc174a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, c] = stdins[0].split(" ").map(Number);
	const as = stdins[1].split(" ").map(Number);

	const totalSum = as.reduce((x: number, y: number) => x + y);

	// 最大の幅を求める
	if(c === 1) {
		console.log(totalSum);
	} else if (c > 1) {
		let totalMaxStartKey = 0;
		let totalMaxEndKey = 0;
		let totalMax = Number.MIN_SAFE_INTEGER;
		let maxKey = 0;
		let max = Number.MIN_SAFE_INTEGER;
		let sum = 0;
		let tmpMax = Number.MIN_SAFE_INTEGER
		for (let i = 0; i < n; i++) {
			if (i >= maxKey) {
				sum = 0;
				for (let j = i; j < n; j++) {
					sum = sum + as[j];
					if (sum > max) {
						maxKey = j;
						max = sum;
						if (max > totalMax) {
							totalMaxStartKey = i;
							totalMaxEndKey = j;
							totalMax = max;
							tmpMax = max;
						}
					}
				}
			} else {
				// sumは最大が来ているとは限らない
				tmpMax = tmpMax - as[i - 1];
				if (tmpMax > totalMax) {
					totalMaxStartKey = i;
					totalMaxEndKey = maxKey;
					totalMax = tmpMax;
				}
			}
		}
		// 最大の幅がマイナスの時
		if (totalMax <= 0) {
			// 何もしない
			console.log(totalSum);
		} else {
			console.log(totalSum - totalMax + totalMax * c);
		}
	} else {
		// 最小の幅を求める
		let totalMinStartKey = 0;
		let totalMinEndKey = 0;
		let totalMin = Number.MAX_SAFE_INTEGER;
		let minKey = 0;
		let min = Number.MAX_SAFE_INTEGER;
		let sum = 0;
		let tmpMin = Number.MIN_SAFE_INTEGER
		for (let i = 0; i < n; i++) {
			if (i >= minKey) {
				sum = 0;
				for (let j = i; j < n; j++) {
					sum = sum + as[j];
					if (sum < min) {
						minKey = j;
						min = sum;
						if (min < totalMin) {
							totalMinStartKey = i;
							totalMinEndKey = j;
							totalMin = min;
							tmpMin = min;
						}
					}
				}
			} else {
				// sumは最小が来ているとは限らない
				tmpMin = tmpMin - as[i - 1];
				if (tmpMin < totalMin) {
					totalMinStartKey = i;
					totalMinEndKey = minKey;
					totalMin = tmpMin;
				}
			}
		}
		// 最大の幅が＋の時
		if (totalMin >= 0) {
			// 何もしない
			console.log(totalSum);
		} else {
			console.log(totalSum - totalMin + totalMin * c);
		}
	}
}

mainArc174a();
