
const stdin = require("fs").readFileSync("/dev/stdin", "utf8");
const stdins = stdin.split("\n");
const a = parseInt(stdins[0]);
const [b, c] = stdins[1].split(" ").map((x: string) => parseInt(x));
const s = stdins[2];

console.log(`${a + b + c} ${s}`);
