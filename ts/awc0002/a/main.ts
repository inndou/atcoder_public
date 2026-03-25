
function mainWbc0002a() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const [n, k] = stdins[0].split(" ").map(Number);
    const as = stdins[1].split(" ").map(Number);

    for(let i = 0; i < n; i++) {
        const a = as[i];
        if(a === k) {
            console.log(i + 1);
            return;
        }
    }

}

mainWbc0002a();

