"use strict";
Object.defineProperty(exports, "__esModule", { value: true });
var mainKeyence2019b = function () {
    var s = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    if (/.*keyence/.test(s)
        || /k.*eyence/.test(s)
        || /ke.*yence/.test(s)
        || /key.*ence/.test(s)
        || /keye.*nce/.test(s)
        || /keyen.*ce/.test(s)
        || /keyenc.*e/.test(s)
        || /keyence.*/.test(s)) {
        console.log("YES");
    }
    else {
        console.log("NO");
    }
    // const keyence = "keyence"
    // let count = 0;
    // let splitChar = "";
    // for(let i = 0; i < s.length; i++) {
    // 	if(s[i] === keyence[count]) { // 一致
    // 		count++;
    // 	} else {
    // 		if(splitChar !== "" && splitChar !== keyence[count] && splitChar !== keyence[count]) {
    // 			console.log("NO");
    // 			return;
    // 		} else {
    // 			splitChar = keyence[count];
    // 		}
    // 	}
    // }
    //
    // if(count !== keyence.length) {
    // 	console.log("NO");
    // 	return;
    // }
    //
    // console.log("YES");
};
mainKeyence2019b();
//# sourceMappingURL=main.js.map