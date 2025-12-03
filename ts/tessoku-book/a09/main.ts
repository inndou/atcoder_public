
function mainTessokuA09() {
    const stdin = require('fs').readFileSync("/dev/stdin", "utf-8")
    const stdins = stdin.split("\n");
    const [h, w, n] = stdins[0].split(" ").map(Number);

    const grids = Array.from({length: h + 1}, () => Array(w + 1).fill(0))
    for(let i = 0; i < n; i++) {
        let [a, b, c, d] = stdins[i + 1].split(" ").map(Number);
        a--; b--; c--; d--
        grids[a][b]++;
        grids[a][d + 1]--;
        grids[c + 1][b]--;
        grids[c + 1][d + 1]++;
    }

    // grids.forEach(lines => {
    //     console.log(lines.join(" "))
    // })

    const cums = Array.from({length: h}, () => Array(w).fill(0))
    for(let i = 0; i < h; i++) {
        for (let j = 0; j < w; j++) {
            let a = j > 0 ? cums[i][j - 1] : 0;
            let b = i > 0 ? cums[i - 1][j] : 0;
            let c = (i > 0 && j > 0) ? cums[i - 1][j - 1] : 0;
            cums[i][j] = a + b - c + grids[i][j];
            // cums[i][j] = cums[i][j - 1] + cums[i][j - 1] - cums[i - 1][j - 1] + grids[i][j];
        }
    }

    cums.forEach(lines => {
        console.log(lines.join(" "))
    })
}

mainTessokuA09();

