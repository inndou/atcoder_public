const mainTessokuA56 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, q] = stdins[0].trim().split(" ").map(Number);
    const s = stdins[1].trim();
    //	const as = stdins[0].trim().split(" ");
    //	let as = [];
    // 数値にする
    const mod = 1000000007n;
    const base = 100n;
    const s_ords = [];
    for (let i = 0; i < n; i++) {
        s_ords[i] = s[i].charCodeAt(0);
    }
    const hundredToNPowers = [];
    hundredToNPowers[0] = 1n;
    for (let i = 1; i <= n; i++) {
        // hundredToNPowers[i] = base ** i % mod;
        hundredToNPowers[i] = hundredToNPowers[i - 1] * base % mod;
    }
    const fullHashes = [];
    fullHashes[0] = 0n;
    for (let i = 1; i <= n; i++) {
        fullHashes[i] = (fullHashes[i - 1] * base + s_ords[i - 1]) % mod;
    }
    for (let i = 0; i < q; i++) {
        const [a, b, c, d] = stdins[i + 2].trim().split(" ");
        let ab_hash = (fullHashes[b] - fullHashes[a - 1] * hundredToNPowers[b - a + 1] % mod + mod) % mod;
        let cd_hash = (fullHashes[d] - fullHashes[c - 1] * hundredToNPowers[d - c + 1] % mod + mod) % mod;
        if (ab_hash === cd_hash) {
            console.log('Yes');
        }
        else {
            console.log('No');
        }
    }
};
mainTessokuA56();
//# sourceMappingURL=main.js.map