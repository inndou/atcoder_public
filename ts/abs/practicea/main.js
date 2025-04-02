var stdin = require("fs").readFileSync("/dev/stdin", "utf8");
var stdins = stdin.split("\n");
var a = parseInt(stdins[0]);
var _a = stdins[1].split(" ").map(function (x) { return parseInt(x); }), b = _a[0], c = _a[1];
var s = parseInt(stdins[2]);
console.log("".concat(a + b + c, " ").concat(s));
//# sourceMappingURL=main.js.map