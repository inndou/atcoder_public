#include <iostream>
#include <vector>
using namespace std;

int main() {
	int n, a, b, k;
	std::cin >> n;
	std::cin >> a >> b;
	std::cin >> k;

	vector<int> vec(n, 0);
	vec.at(a - 1)++;
	vec.at(b - 1)++;
	for(int i = 0; i < k; i++) {
		int p;
		cin >> p;
		vec[p - 1]++;
	}

	bool ans = true;
	for(int i = 0; i < n; i++) {
		if(vec.at(i) > 1) {
			ans = false;
			break;
		}
	}

	if(ans) {
		cout << "YES";
	} else {
		cout << "NO";
	}
	cout << endl;
}

