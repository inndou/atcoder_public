
function mainWbc0014c() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const [n, k] = stdins[0].split(" ").map(Number);
    const ss: number[] = stdins[1].split(" ").map(Number);

    const target = ss[k - 1];
    ss.sort((x: number, y: number) => y - x);
    // console.log(target)
    let ans = 0;
    for(let i = 0; i < n; i++) {
        // console.log(ss[i])
        if(ss[i] < target) ans++;
    }
    console.log(ans)
}

mainWbc0014c();

