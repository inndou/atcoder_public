#include <iostream>
using namespace std;

int main() {
	int n;
	string s;
	std::cin >> n >> s;

	string accessory = "b";
	if(n == 1 && s == "b") {
		cout << "0" << endl;
		return 0;
	}

	for(int i = 1; i < n; i++) {
		if(i % 3 == 0) {
			accessory = "b" + accessory + "b";
		} else if(i % 3 == 1) {
			accessory = "a" + accessory + "c";
		} else {
			accessory = "c" + accessory + "a";
		}
		// cout << accessory << endl;

		if (accessory == s) {
			cout << i << endl;
			return 0;
		}
	}

	cout << "-1" << endl;
}

