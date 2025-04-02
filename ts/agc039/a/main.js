var mainAgc039a = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    var s = stdins[0];
    var k = Number(stdins[1]);
    var charStart = s[0];
    var countStart = 1;
    for (var i = 1; i < s.length; i++) {
        var char = s[i];
        if (char === charStart) {
            countStart++;
        }
        else {
            break;
        }
    }
    var charEnd = s[0];
    var countEnd = 1;
    for (var i = 1; i < s.length; i++) {
        var char = s[i];
        if (char === charEnd) {
            countEnd++;
        }
        else {
            break;
        }
    }
    // 切りがいいとコリで区切る
    var targetTop = '';
    var targetMiddle = '';
    var targetBottom = '';
    if (charStart === charEnd) {
        targetTop = s.slice(0, countStart);
        targetMiddle = s.slice(countStart) + s.slice(0, countEnd);
        targetBottom = s.slice(s.length - countEnd - 1);
    }
    else {
        targetMiddle = s;
    }
    console.log(targetTop);
    console.log(targetMiddle);
    console.log(targetBottom);
    // let changeNumber = 0
    // let charPre = '';
    // for(let i = 0; i < s.length; i++) {
    // 	if(charPre === s[i]) {
    // 		changeNumber++;
    // 		charPre = ''; // 次は必ずok
    // 	} else {
    // 		charPre = s[i];
    // 	}
    // }
};
mainAgc039a();
//# sourceMappingURL=main.js.map