#include <iostream>
#include <vector>
using namespace std;

int main() {
	vector<vector<char>> maps(4, vector<char>(4));
	for(int i = 0; i < 4; i++) {
		for(int j = 0; j < 4; j++) {
			cin >> maps.at(i).at(j);
		}
	}

	for(int i = 3; i >= 0; i--) {
		for(int j = 3; j >= 0; j--) {
			cout << maps.at(i).at(j);
			if(j == 0) {
				cout << endl;
			} else {
				cout << ' ';
			}
		}
	}
}

