#include <iostream>
using namespace std;

int main() {
	int a, b, c;
	cin >> a >> b >> c;

	bool canPlus = false;
	if(a + b == c) {
		canPlus = true;
	}
	bool canMinus = false;
	if(a - b == c) {
		canMinus = true;
	}

	if (canPlus && canMinus) {
		cout << "?";
	} else if(canPlus && !canMinus) {
		cout << "+";
	} else if(!canPlus && canMinus) {
		cout << "-";
	} else {
		cout << "!";
	}
	cout << endl;
}

