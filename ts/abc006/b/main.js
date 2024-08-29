var main = function () {
    var n = parseInt(require("fs").readFileSync("/dev/stdin", "utf8").trim());
    var as = [];
    as[0] = 0;
    as[-1] = 0;
    as[-2] = 0;
    for (var i = 1; i <= n; i++) {
        as[i] = as[i - 1] + as[i - 2] + as[i - 3];
    }
    console.log(as[n]);
};
main();
//# sourceMappingURL=main.js.map