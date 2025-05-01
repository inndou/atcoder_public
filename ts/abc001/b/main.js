const mainAbc001b = () => {
    const m = require("fs").readFileSync("/dev/stdin", "utf8");
    let ans = '';
    if (m < 100) {
        ans = '00';
    }
    else if (m <= 5000) {
        ans = (m / 100).toString().padStart(2, '0');
    }
    else if (m <= 30000) {
        ans = (m / 1000 + 50).toString();
    }
    else if (m <= 70000) {
        ans = ((m / 1000 - 30) / 5 + 80).toString();
    }
    else {
        ans = '89';
    }
    console.log(ans);
};
mainAbc001b();
//# sourceMappingURL=main.js.map