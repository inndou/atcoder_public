#include <iostream>
#include <vector>
using namespace std;

int main() {
	int n;
	std::cin >> n;
	vector<int> as(n);
	int sum = 0;
	int soft_num = 0;
	for(int i = 0; i < n; i++) {
		int a;
		std::cin >> a;
		if( a > 0) {
			sum += a;
			soft_num++;
		}
	}

	cout << (sum + soft_num - 1) / soft_num << endl;
}

