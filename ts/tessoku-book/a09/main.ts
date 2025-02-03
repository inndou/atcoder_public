
function mainTessokuA09() {
    const stdin = require('fs').readFileSync("/dev/stdin", "utf-8")
    const stdins = stdin.split("\n");
    const [h, w, n] = stdins[0].split(" ").map(Number);

    // imosの作成
    const dists: number[][] = Array.from({length: h + 2}, () => Array(w + 2).fill(0))
    for(let i = 0; i < n; i++) {
        const [a, b, c, d] = stdins[i + 1].split(" ").map(Number);
        dists[a][b]++;
        dists[a][d + 1]--;
        dists[c + 1][b]--;
        dists[c + 1][d + 1]++;
    }

    for(let i = 1; i <= h; i++) {
        for(let j = 1; j <= w; j++) {
            dists[i][j] += dists[i][j - 1] + dists[i - 1][j] - dists[i - 1][j - 1];
        }
    }

    for(let i = 1; i <= h; i++) {
        let ans = "";
        for(let j = 1; j <= w; j++) {
            ans += dists[i][j] + " ";
        }
        console.log(ans.trim());
    }


}

mainTessokuA09();

