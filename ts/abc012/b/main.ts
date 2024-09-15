
const abck012b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();

	const n = parseInt(stdin);

	const h = Math.floor(n / 3600);
	const m = Math.floor((n % 3600) / 60);
	const s = n % 60;

	console.log(`${String(h).padStart(2, "0")}:${String(m).padStart(2, "0")}:${String(s).padStart(2, "0")}`);
}

abck012b();
