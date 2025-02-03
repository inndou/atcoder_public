function mainTessokuA11() {
    var stdin = require('fs').readFileSync("/dev/stdin", "utf-8");
    var stdins = stdin.split("\n");
    var _a = stdins[0].split(" ").map(Number), n = _a[0], x = _a[1];
    var as = stdins[1].split(" ").map(Number);
    var ok = -1;
    var ng = as.length;
    while (ng - ok > 0) {
        var mid = Math.floor((ok + ng) / 2);
        if (as[mid] <= x) {
            ok = mid;
        }
        else {
            ng = mid;
        }
    }
    console.log(ok);
}
mainTessokuA11();
//# sourceMappingURL=main.js.map