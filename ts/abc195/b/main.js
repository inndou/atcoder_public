var mainAbc195b = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var _a = stdin.split(" ").map(function (x) { return parseInt(x); }), a = _a[0], b = _a[1], w_tmp = _a[2];
    var w = w_tmp * 1000;
    var isSuccess = false;
    for (var i = 0; i <= 1000000; i++) {
        if (i == 1000) {
            var hoge = "";
        }
        if (i * a <= w && w <= i * b) {
            isSuccess = true;
            break;
        }
    }
    if (!isSuccess) {
        console.log("UNSATISFIABLE");
        return;
    }
    // 左端
    var max;
    if (w % a == 0) {
        max = Math.floor(w / a);
    }
    else {
        max = Math.floor(w / a);
    }
    // 右端
    var min;
    if (w % b == 0) {
        min = Math.floor(w / b);
    }
    else {
        min = Math.floor(w / b) + 1;
    }
    console.log(min, max);
};
mainAbc195b();
//# sourceMappingURL=main.js.map