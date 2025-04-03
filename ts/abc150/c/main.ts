
function mainAbc150c() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");

    const n = parseInt(stdins[0].trim());
    const ps = stdins[1].trim().split(" ").map((x: string) => parseInt(x));
    const qs = stdins[2].trim().split(" ").map((x: string) => parseInt(x));

    const permutations = generateAllPermutations([...Array(n).keys()].map(x => x + 1).join(""));
    const ps_string = ps.join("");
    const qs_string = qs.join("");
    let ps_rank = 0;
    let qs_rank = 0;
    for (const [key, permutation] of permutations.entries()) {
        if(ps_string === permutation) {
            ps_rank = key;
        }
        if(qs_string === permutation) {
            qs_rank = key;
        }
    }
    // console.log(permutations);
    // console.log(ps_rank, qs_rank);
    console.log(Math.abs(ps_rank - qs_rank));
}

function generateAllPermutations(text: string): string[] {
    // 再帰完了条件
    if(text.length === 1) {
        return [text];
    }

    const permutations: string[] = []
    for(let i = 0; i < text.length; i++) {
        // const prefix = text.substring(0, i);
        // const char = text.substring(i, i + 1);
        // const suffix = text.substring(i + 1);
        const prefix = text.slice(0, i);
        const char = text.slice(i, i + 1);
        const suffix = text.slice(i + 1);

        const permutationTmps = generateAllPermutations(prefix + suffix)
        for(const permutationTmp of permutationTmps) {
            permutations.push(char + permutationTmp)
        }

    }
    return permutations;
}

mainAbc150c();

