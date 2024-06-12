
const input = require("fs").readFileSync("/dev/stdin", "utf8");
const args = input.split(' ');
const a = parseInt(args[0]);
const b = parseInt(args[1]);

for(let c = 0; c <= 255; c++) {
    if((a ^ c) === b) {
        console.log(c);
    }
}



