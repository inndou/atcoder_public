function mainTessokuA13() {
    var stdin = require('fs').readFileSync('/dev/stdin', 'utf-8');
    var stdins = stdin.trim().split("\n");
    var _a = stdins[0].split(" ").map(Number), n = _a[0], k = _a[1];
    var as = stdins[1].split(" ").map(Number);
    var j = 1;
    var ans = 0;
    for (var i = 0; i < n; i++) {
        while (n > j && as[j] - as[i] <= k) {
            j++;
        }
        if (j >= n) {
            ans += (j - i) - 1;
            break;
        }
        ans += (j - i);
        if (i >= j) {
            j++;
        }
    }
    console.log(ans);
}
mainTessokuA13();
//# sourceMappingURL=main.js.map