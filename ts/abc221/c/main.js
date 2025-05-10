function generateAllPermutationsAbc221c(text) {
    if (text.length === 1) {
        return [text];
    }
    let AllPermutations = [];
    for (let i = 0; i < text.length; i++) {
        const char = text[i];
        const rest = text.slice(0, i) + text.slice(i + 1);
        let permutations = generateAllPermutationsAbc221c(rest);
        permutations.map(x => {
            return char + x;
        });
        AllPermutations = [...AllPermutations, ...permutations];
    }
    return AllPermutations;
}
const mainAbc221c = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const n = stdins[0].trim();
    //	const [n, m] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
    const allPermutations = generateAllPermutationsAbc221c(n);
    console.log(allPermutations);
};
mainAbc221c();
//# sourceMappingURL=main.js.map