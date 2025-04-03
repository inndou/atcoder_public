#include <algorithm>
#include <iostream>
#include <string>
using namespace std;

int main() {
	string s;
	cin >> s;

	char first = s[0];
	if(islower(first)) {
		first = static_cast<char>(first - 32);
	}
	string rest = s.substr(1);
	transform(rest.begin(), rest.end(), rest.begin(), ::tolower);
	cout << first << rest << endl;
}

