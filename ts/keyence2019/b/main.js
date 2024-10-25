var mainKeyence2019b = function () {
    var s = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var keyence = "keyence";
    var count = 0;
    var splitChar = "";
    for (var i = 0; i <= s.length; i++) {
        if (s[i] === keyence[count]) { // 一致
            count++;
        }
        else {
            if (splitChar !== "" && splitChar !== keyence[count]) {
                console.log("NO");
                return;
            }
            else {
                splitChar = keyence[count];
            }
        }
    }
    if (count !== keyence.length) {
        console.log("NO");
        return;
    }
    console.log("YES");
};
mainKeyence2019b();
//# sourceMappingURL=main.js.map