
const mainTessokuA04 = () => {
    let n = Number(require("fs").readFileSync("/dev/stdin", "utf8").trim());

    let str = "";
    while(n > 0) {
        str = (n % 2).toString() + str;
        n = Math.floor(n / 2)
    }
    console.log(str.padStart(10, '0'))


    // let s = "";
    // while (n > 0) {
    //     s = (n % 2).toString() + s
    //     n = Math.floor(n / 2)
    // }
    // console.log(s.padStart(10, "0"))
}

mainTessokuA04();

