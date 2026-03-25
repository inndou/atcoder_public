
function mainTessokuA08(){
    const stdin = require("fs").readFileSync("/dev/stdin", "utf-8");
    const stdins = stdin.split("\n");
    const [h, w] = stdins[0].split(" ").map(Number);

    const grids = [];
    for(let y = 0; y < h; y++) {
        grids.push(stdins[y + 1].split(" ").map(Number));
    }

    const cums = Array.from({length: h + 1}, () => Array(w + 1).fill(0))
    for(let y = 1; y <= h; y++) {
        for (let x = 1; x <= w; x++) {
            cums[y][x] = cums[y - 1][x] + cums[y][x - 1] - cums[y - 1][x - 1] + grids[y - 1][x - 1];
        }
    }

    // console.log(grids)
    // console.log(cums)
    const [q] = stdins[h + 1].split(" ").map(Number);
    for(let i = 0; i < q; i++) {
        const [a, b, c, d] = stdins[i + h + 2].split(" ").map(Number);
        // console.log(a, b, c, d);
        const ans = cums[c][d] - cums[c][b - 1] - cums[a - 1][d] + cums[a - 1][b - 1];
        console.log(ans)
    }
}

mainTessokuA08();

