var mainAbc298c = function () {
    var _a, _b;
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    var n = parseInt(stdins[0]);
    var q = parseInt(stdins[1]);
    // クエリの処理
    var boxCards = {};
    var cardBoxes = {};
    for (var k = 2; k < q + 2; k++) {
        var queries = stdins[k].split(" ").map(function (x) { return parseInt(x); });
        var i = queries[1];
        if (queries[0] === 1) {
            var j = queries[2]; // box
            (_a = boxCards[j]) !== null && _a !== void 0 ? _a : (boxCards[j] = []);
            boxCards[j].push(i);
            (_b = cardBoxes[i]) !== null && _b !== void 0 ? _b : (cardBoxes[i] = []);
            cardBoxes[i].push(j);
        }
        else if (queries[0] == 2) {
            boxCards[i].sort();
            console.log(boxCards[i].join(" "));
        }
        else {
            cardBoxes[i] = Array.from(new Set(cardBoxes[i]));
            cardBoxes[i].sort();
            console.log(cardBoxes[i].join(" "));
        }
    }
};
mainAbc298c();
//# sourceMappingURL=main.js.map