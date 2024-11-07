#include <iostream>
#include <limits>
#include <set>
#include <vector>
using namespace std;

int main() {
	int n;
	cin >> n;

	int maxSize = 10000;

	vector<int> ss(n);
	for(int i = 0; i < n; i++) {
		cin >> ss.at(i);
	}

	vector<bool> dp(maxSize + 1, false);
	dp[0] = true;
	for(int i = 0; i <= maxSize; i++) {
		if(dp[i] == false) {
			continue;
		}
		for(int j = 0; j < n; j++) {
			if(dp[i + ss[j]] == true) {
				// 追加あり
				dp[i + ss[j]] = true;
			}
		}
	}

	int max = numeric_limits<int>::min();
	for(int i = 0; i <= maxSize; i++) {
		if(dp[i] == true && i > max && i % 10 != 0) {
			max = i;
		}
	}

	if(max == numeric_limits<int>::min()) {
		cout << 0;
	} else {
		cout << max;
	}
	cout << endl;
}

