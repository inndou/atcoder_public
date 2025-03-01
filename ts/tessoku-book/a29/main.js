var mainTessokuA29 = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    //	const n = Number(stdins[0]);
    var _a = stdins[0].split(" ").map(Number), a = _a[0], b = _a[1];
    //	const as = stdins[0].split(" ");
    //	let as = [];
    //	for(let i = 0; i < n; i++) {
    //		as.push(stdins[0].split(" "));
    //	}
    var mod = 1000000007;
    var b_cur = b;
    var mul = 0;
    var rest = 0;
    var ans = 0;
    console.log(powerTessokuA29(a, b, mod));
    // while (true) {
    // 	b_cur = Math.floor(b_cur / 2);
    // 	if(b_cur === 0) {
    // 		break;
    // 	}
    // 	mul++;
    // }
    // rest = b % (2 ** mul);
    // console.log(mul);
    // console.log(rest);
    //
    // console.log(ans)
};
function powerTessokuA29(x, y, mod) {
    var result = 1;
    var loop_max = 30;
    for (var i = 0; i < loop_max; i++) {
        var two_to_i_power = Math.pow(2, i);
        if (y & two_to_i_power) {
            result = (result * x) % mod;
            x = (x * x) % mod;
        }
    }
    return result;
}
mainTessokuA29();
//# sourceMappingURL=main.js.map