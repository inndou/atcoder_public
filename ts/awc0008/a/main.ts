
function mainWbc0008a() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const [n, w, k] = stdins[0].split(" ").map(Number);
    // const as = stdins[1].split(" ").map(Number);

    if(w >= k * (n - 1)) {
        console.log("Yes")
    } else {
        console.log("No")
    }
}

mainWbc0008a();

