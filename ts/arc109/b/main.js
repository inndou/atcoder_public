var mainArc109b = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var n = BigInt(stdin);
    if (n === 1n) {
        console.log(1);
        return;
    }
    else if (n === 2n) {
        console.log(1);
        return;
    }
    else if (n === 5n) {
        // console.log(1);
        // return;
    }
    var mul = 0n;
    var sub = 0n;
    for (var i = 0n; i < n; i++) {
        if (i * (i + 1n) > n * 2n) {
            break;
        }
        sub = i;
    }
    console.log(String(n - sub + 1n));
};
mainArc109b();
//# sourceMappingURL=main.js.map