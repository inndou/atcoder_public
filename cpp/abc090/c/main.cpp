#include <iostream>
#include <limits>
using namespace std;

int main() {
	long n, m;
	cin >> n >> m;

	if(n == 1 && m == 1 ) {
		cout << 1;
	} else if(n >= 2 && m == 1) {
		cout << n - 2;
	} else if(n == 1 && m >= 2) {
		cout << m - 2;
	} else { // 偶奇
		long ans = 0;
		// 角
		ans += 0;
		// 辺
		ans += 0;
		// 中身
		ans += (n - 2) * (m - 2);
		cout << ans;
	}

	cout << endl;
}

