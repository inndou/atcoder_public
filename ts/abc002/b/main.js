var mainAbc002b = function () {
    var s = require("fs").readFileSync("/dev/stdin", "utf8");
    var ans = s.replace(/[aiueo]/g, "", "g");
    console.log(ans);
};
mainAbc002b();
//# sourceMappingURL=main.js.map