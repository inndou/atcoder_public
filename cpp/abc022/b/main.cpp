#include <iostream>
#include <map>
#include <vector>
using namespace std;

int main() {
	int n;
	std::cin >> n;

	map<int, int> maps;
	for(int i = 0; i < n; i++) {
		int a;
		std::cin >> a;
		if(maps.count(a - 1) == 0) {
			maps[a - 1] = 1;
		} else {
			maps[a - 1]++;
		}
	}

	int ans = 0;
	for(const auto& [key, value]: maps) {
		// cout << key << value << endl;

		int num = value;

		if(num >= 2) {
			ans += num - 1;
		}
	}

	cout << ans << endl;
}

