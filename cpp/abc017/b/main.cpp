#include <iostream>
#include <regex>

using namespace std;

int main() {
	string s;
	cin >> s;

	regex pattern(R"((ch|o|k|u)*)");
	if(regex_match(s, pattern)) {
		cout << "YES";
	} else {
		cout << "NO";
	}
	cout << endl;
}

