
function mainWbc0008b() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const [n] = stdins[0].split(" ").map(Number);
    const hs = stdins[1].split(" ").map(Number);

    let max = -1;
    let ans = 0;
    hs.forEach((h: number) => {
        if(h > max) {
            ans++;
            max = h;
        }
    })

    console.log(ans)
}

mainWbc0008b();

