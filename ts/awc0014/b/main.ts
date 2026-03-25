
function mainWbc0014b() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const [n, v] = stdins[0].split(" ").map(Number);
    const ds = stdins[1].split(" ").map(Number);
    const ts = stdins[2].split(" ").map(Number);

    let anss = [];
    let sum = 0;
    for(let i = 0; i < n; i++) {
        sum += ds[i];
        if(sum < ts[i] * v) {
            anss.push(i + 2)
        }
    }
    if(anss.length === 0) {
        console.log(-1);
    } else {
        console.log(anss.join(" "));
    }
}

mainWbc0014b()

