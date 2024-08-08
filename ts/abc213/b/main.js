var abc213b = function () {
    var input = require("fs").readFileSync("/dev/stdin", "utf8");
    var inputs = input.split("\n");
    var n = inputs[0];
    var a = inputs[1];
    // const n = "6";
    // const a = "1 123 12345 12 1234 123456";
    var as = a.split(" ");
    var anss = as.map(function (value, key) { return ({ key: key, value: value }); })
        .sort(function (a, b) { return (Number(b.value) - Number(a.value)); });
    console.log(anss[1].key + 1);
};
// 一番ok
abc213b();
//# sourceMappingURL=main.js.map