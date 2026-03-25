
function tessokuA15() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf-8");
    const stdins = stdin.trim().split("\n");
    const n = Number(stdins[0]);
    const as = stdins[1].split(" ").map(Number);

    const aUniques: number[] = Array.from(new Set(as))
    aUniques.sort((x, y) => x - y)
    const uniqueAs:Record<number, number> = {}
    aUniques.forEach((unique, a) => {
       uniqueAs[unique] = a;
    });

    const anss = []
    for(let i = 0; i < n; i++) {
        anss.push(uniqueAs[as[i]] + 1)
    }
    console.log(anss.join(" "))

    // // TODO キーソート
    // let values: [number, number][] = []
    // for(let i = 0; i < n; i++ ) {
    //     values.push([i, as[i]]); // 0 key 1 value
    // }
    // values.sort((x, y) => x[1] - y[1])
    // let value_prev = -1;
    // let count = 1;
    // for(let i = 0; i < n; i++ ) {
    //     if(i === 0) {
    //         value_prev = values[i][1];
    //         values[i][1] = 1;
    //         continue;
    //     }
    //
    //     if(values[i][1] !== value_prev) {
    //         count++;
    //     }
    //     value_prev = values[i][1];
    //     values[i][1] = count;
    // }
    // values.sort((x, y) => x[0] - y[0])
    // const anss = [];
    // for(let i = 0; i < n; i++ ) {
    //     anss.push(values[i][1]);
    // }
    // console.log(anss.join(" "))
}

tessokuA15();


