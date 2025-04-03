
function mainTessokuA08(){
    const stdin = require("fs").readFileSync("/dev/stdin", "utf-8");
    const stdins = stdin.split("\n");
    const [h, w] = stdins[0].split(" ").map(Number);

    const xs = [];
    for(let i = 0; i < h; i++ ) {
        xs.push(stdins[i + 1].trim().split(" ").map(Number))
    }

    const dists = Array.from({length: h + 1}, () => Array(w + 1).fill(0));

    for(let i = 1; i < h + 1; i++) {
        for(let j = 1; j < w + 1; j++) {
            dists[i][j] = dists[i][j - 1] + xs[i - 1][j- 1];
        }
    }
    for(let j = 1; j < w + 1; j++) {
        for (let i = 1; i < h + 1; i++) {
            dists[i][j] = dists[i][j] + dists[i - 1][j]
        }
    }

    const q = Number(stdins[h + 1]);
    for(let i = 0; i < q; i++) {
        const [a, b, c, d] = stdins[i + h + 2].split(" ").map(Number);

        console.log(dists[c][d] - dists[c][b - 1] - dists[a - 1][d] + dists[a - 1][b - 1]);
    }

}


mainTessokuA08();

