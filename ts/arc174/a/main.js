var mainArc174a = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    var _a = stdins[0].split(" ").map(Number), n = _a[0], c = _a[1];
    var as = stdins[1].split(" ").map(Number);
    var totalSum = as.reduce(function (x, y) { return x + y; });
    // 最大の幅を求める
    if (c === 1) {
        console.log(totalSum);
    }
    else if (c > 1) {
        var totalMaxStartKey = 0;
        var totalMaxEndKey = 0;
        var totalMax = Number.MIN_SAFE_INTEGER;
        var maxKey = 0;
        var max = Number.MIN_SAFE_INTEGER;
        var sum = 0;
        for (var i = 0; i < n; i++) {
            if (i >= maxKey) {
                sum = 0;
                for (var j = i; j < n; j++) {
                    sum = sum + as[j];
                    if (sum > max) {
                        maxKey = j;
                        max = sum;
                        if (max > totalMax) {
                            totalMaxStartKey = i;
                            totalMaxEndKey = j;
                            totalMax = max;
                        }
                    }
                }
            }
            else {
                sum = sum - as[i - 1];
                if (sum > max) {
                    max = sum;
                    if (max > totalMax) {
                        totalMaxStartKey = i;
                        totalMaxEndKey = maxKey;
                        totalMax = max;
                    }
                }
            }
        }
        // 最大の幅がマイナスの時
        if (totalMax <= 0) {
            // 何もしない
            console.log(totalSum);
        }
        else {
            console.log(totalSum - totalMax + totalMax * c);
        }
        console.log(totalMaxStartKey);
        console.log(totalMaxEndKey);
        console.log(totalMaxEndKey);
    }
    else {
        // 最小の幅を求める
        var totalMinStartKey = 0;
        var totalMinEndKey = 0;
        var totalMin = Number.MAX_SAFE_INTEGER;
        var minKey = 0;
        var min = Number.MAX_SAFE_INTEGER;
        var sum = 0;
        for (var i = 0; i < n; i++) {
            if (i >= minKey) {
                sum = 0;
                for (var j = i; j < n; j++) {
                    sum = sum + as[j];
                    if (sum < min) {
                        minKey = j;
                        min = sum;
                        if (min < totalMin) {
                            totalMinStartKey = i;
                            totalMinEndKey = j;
                            totalMin = min;
                        }
                    }
                }
            }
            else {
                sum = sum - as[i - 1];
                if (sum < min) {
                    min = sum;
                    if (min < totalMin) {
                        totalMinStartKey = i;
                        totalMinEndKey = minKey;
                        totalMin = min;
                    }
                }
            }
        }
        // 最大の幅が＋の時
        if (totalMin >= 0) {
            // 何もしない
            console.log(totalSum);
        }
        else {
            console.log(totalSum - totalMin + totalMin * c);
        }
        console.log(totalMinStartKey);
        console.log(totalMinEndKey);
        console.log(totalMinEndKey);
    }
};
mainArc174a();
//# sourceMappingURL=main.js.map