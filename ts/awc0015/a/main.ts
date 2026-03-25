
function mainWbc0014a() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const [n, r, t] = stdins[0].split(" ").map(Number);
    const ps = stdins[1].split(" ").map(Number);

    const anss = [];
    for(let i = 0; i < n; i++) {
        const p = ps[i];
        let ans = 0;
        for (let j = 1; j <= r; j++) {
            if (j * p <= t) {
                ans = j;
            }
        }
        anss.push(ans)
    }
    console.log(anss.join(" "))

}

mainWbc0014a();

