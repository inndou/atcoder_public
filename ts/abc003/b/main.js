var mainAbc003a = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8");
    var _a = stdin.split("\n").map(function (x) { return x.trim(); }), s = _a[0], t = _a[1];
    var at_char = "atcoder";
    for (var i = 1; i < s.length; i++) {
        if (s[i] === '@') {
            if (!at_char.includes(t[i]) && t[i] !== '@') {
                console.log('You will lose');
                return;
            }
        }
        else if (t[i] === '@') {
            if (!at_char.includes(s[i]) && s[i] !== '@') {
                console.log('You will lose');
                return;
            }
        }
        else {
            if (s[i] !== t[i]) {
                console.log('You will lose');
                return;
            }
        }
    }
    console.log('You can win');
};
mainAbc003a();
//# sourceMappingURL=main.js.map