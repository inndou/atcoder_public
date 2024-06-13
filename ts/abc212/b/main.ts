
const abc212b = () => {
    const x = require("fs").readFileSync("/dev/stdin", "utf8")
    // const x = '0112';
    const xs = [...x];

    let isSame = true;
    let x_prev = xs[0];
    for(let i = 1; i < 4; i++) {
        // 同じかどうか
        if (x[i] !== x_prev) {
            isSame = false;
        }
        x_prev = x[i];
    }
    if(isSame) {
        console.log("Weak");
        return;
    }

    let isSec = true;
    x_prev = xs[0];
    for(let i = 1; i < 4; i++) {
        // 同じかどうか
        // 連続かどうか
        if(
            x[i] !== (parseInt(x_prev) + 1).toString()
            && (x_prev != "9" || x[i] != "0")
        ) {
            isSec = false;
        }
        x_prev = x[i];
    }
    if(isSec) {
        console.log("Weak");
        return;
    }

    console.log("Strong");
}


abc212b();