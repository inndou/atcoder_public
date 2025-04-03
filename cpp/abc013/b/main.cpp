#include <iostream>
using namespace std;

int main() {
	int a, b;
	cin >> a >> b;
	int min = abs(b - a);
	if(min > abs(b + 10 - a)) {
		min = abs(b + 10 - a);
	}
	if(min > abs(b - 10 - a)) {
		min = abs(b - 10 - a);
	}

	cout << min << endl;
}

