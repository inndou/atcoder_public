function generateAllPermutations(s) {
    // 再起完了条件
    if (s.length <= 1) {
        return [s];
    }
    let permutationSet = new Set();
    // let permutations: string[] = [];
    for (let i = 0; i < s.length; i++) {
        const sPrefix = s.substring(0, i);
        const sSuffix = s.substring(i + 1);
        const permutationTmps = generateAllPermutations(sPrefix + sSuffix);
        for (let permutationTmp of permutationTmps) {
            permutationSet.add(s[i] + permutationTmp);
        }
    }
    return [...permutationSet];
}
const mainAbc232c = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, m] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    const abDists = {};
    const abs = stdins.slice(1, n + 1).map((stdin) => {
        const [a, b] = stdin.trim().split(" ").map(Number);
        abDists[a] ??= [];
        abDists[a].push(b);
        abDists[b] ??= [];
        abDists[b].push(a);
        return [a, b];
    });
    const cdDists = {};
    const cds = stdins.slice(n + 2, 2 * n + 2).map((stdin) => {
        const [c, d] = stdin.trim().split(" ").map(Number);
        cdDists[c] ??= [];
        cdDists[c][d] = true;
        cdDists[d] ??= [];
        cdDists[d][c] = true;
        return [c, d];
    });
    const s = [...Array(4).keys()].map(x => x + 1).join("");
    const permutations = generateAllPermutations(s);
    permutations.forEach(permutation => {
        const changes = [...permutation];
        if (permutation === '3214') {
            const hoge = '';
        }
        let isMatch = true;
        for (const [a, bs] of Object.entries(abDists)) {
            const aNum = Number(a);
            for (const b of bs) {
                // abのcdへの変換
                const c = Number(changes[aNum - 1]);
                const d = Number(changes[b - 1]);
                if (typeof cdDists[c] === "undefined"
                    || typeof cdDists[c][d] === "undefined") {
                    isMatch = false;
                }
            }
        }
        if (isMatch) {
            console.log('Yes');
            return;
        }
    });
    console.log('No');
};
mainAbc232c();
//# sourceMappingURL=main.js.map