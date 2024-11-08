#include <iostream>
using namespace std;

int main() {
	string s;
	cin >> s;

	string ans;
	for(int i = 0; i < s.size(); i++) {
		if(s.at(i) == '0') {
			ans += s[i];
		} else if(s.at(i) == '1') {
			ans += s[i];
		} else {
			if(s.empty() ) {
				ans = ans.substr(0, ans.size() - 1);
			}
		}
	}

	cout << ans << endl;

}

