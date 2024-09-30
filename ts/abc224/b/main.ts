

const x  = 'a'

const mainAbc224b = () => {
    const n = require("fs").readFileSync("/dev/stdin", "utf8");
    // const n = "3 3\n" +
    // 	"2 1 4\n" +
    // 	"3 1 3\n" +
    // 	"6 4 1"
    // const n = "2 4\n" +
    // 	"4 3 2 1\n" +
    // 	"5 6 7 8"

    const lines = n.trim().split("\n");

    const [h, w] = lines[0].trim().split(" ").map((num: string) => parseInt(num));
    const maps = [];
    for(let i = 1; i < lines.length; i++) {
        maps.push(lines[i].trim().split(" ").map((num: string) => parseInt(num)));
    }

    for(let i1 = 0; i1 < h; i1++) {
        for(let j1 = 0; j1 < w; j1++) {
            for (let i2 = 0; i2 < h; i2++) {
                for (let j2 = 0; j2 < w; j2++) {
                    if(i1 <= i2 && j1 <= j2) {
                        if(maps[i1][j1] + maps[i2][j2] > maps[i2][j1] + maps[i1][j2]) {
                            console.log('No');
                            return;
                        }
                    }
                }
            }
        }
    }

    console.log('Yes');

}


mainAbc224b();