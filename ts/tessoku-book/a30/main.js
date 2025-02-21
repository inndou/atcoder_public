var mainTessokuA30 = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    //	const n = Number(stdins[0]);
    var _a = stdins[0].split(" ").map(Number), n = _a[0], r = _a[1];
    //	const as = stdins[0].split(" ");
    //	let as = [];
    //	for(let i = 0; i < n; i++) {
    //		as.push(stdins[0].split(" "));
    //	}
    var mod = 1000000007;
    var $numerator = factorial(n, mod);
    var $denominator = factorial(r, mod) * factorial(n - r, mod);
    var ans = $numerator * power($denominator, mod - 2, mod) % mod;
    console.log(ans);
};
function power(x, y, mod) {
    var result = 1;
    var i_max = 30; // 数値が上がりすぎないようにある程度の数に収める
    for (var i = 0; i < i_max; i++) {
        var two_to_i_power = Math.pow(2, i);
        if ((y / two_to_i_power) % 2 == 1) {
            result = result * x % mod;
        }
        x = (x * x) % mod;
    }
    return result;
}
function factorial(x, mod) {
    if (x === 0) {
        return 1;
    }
    return x * factorial(x - 1, mod);
}
mainTessokuA30();
//# sourceMappingURL=main.js.map