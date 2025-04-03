#include <iostream>
#include <vector>
using namespace std;

int main() {
	string s;
	cin >> s;

	// WBWBWWBWBWBW
	// WWBWBWW
	// WWBWBWBWW
	string bw1 = "WWBWBWW";
	string bw2 = "WWBWBWBWW";
	vector<string> melodies = {"Do", "Do", "Re", "Re", "Mi", "Fa", "Fa", "So", "So", "La", "La", "Si"};
	std::size_t index = s.find(bw1);
	if(index == std::string::npos) {
		std::size_t index_sub = s.find(bw2);
		if(index_sub == std::string::npos) {
			cout << "No index";
		} else {
			cout << melodies[(12 - (index - 4)) % 12] << endl; // 12文字
		}
	} else {
		cout << melodies[(12 - (index + 1)) % 12] << endl; // 12文字
	}

	return 0;
}

