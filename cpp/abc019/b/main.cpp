#include <iostream>
using namespace std;

int main() {
	string  s;
	cin >> s;

	char char_prev = s[0];
	int same_char_count = 1;
	for(int i = 1; i < s.size(); i++) {
		char char_cur = s[i];
		if(char_cur == char_prev) {
			same_char_count++;
		} else {
			cout << char_prev << same_char_count;
			same_char_count = 1;
		}
		char_prev = char_cur;
	}
	cout << char_prev << same_char_count;
	same_char_count = 1;

	cout << endl;
}

