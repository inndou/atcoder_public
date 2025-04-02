var mainTessokuA04 = function () {
    var n = Number(require("fs").readFileSync("/dev/stdin", "utf8").trim());
    var ans = "";
    while (n > 1) {
        ans += n % 2;
        n = Math.floor(n / 2);
    }
    console.log(ans);
};
mainTessokuA04();
//# sourceMappingURL=main.js.map