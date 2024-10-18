function mainAbc150c() {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    var n = parseInt(stdins[0].trim());
    var ps = stdins[1].trim().split(" ").map(function (x) { return parseInt(x); });
    var qs = stdins[2].trim().split(" ").map(function (x) { return parseInt(x); });
    generateAllPermutations(qs.join(""));
}
function generateAllPermutations(text) {
    // TODO 再帰完了条件
    for (var i = 0; i < text.length; i++) {
        var prefix = text.substring(i);
        var char = text.substring(i, i + 1);
        var suffix = text.substring(i + 1);
        console.log(prefix, char, suffix);
    }
}
mainAbc150c();
//# sourceMappingURL=main.js.map