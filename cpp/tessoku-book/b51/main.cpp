#include <iostream>
#include <string>
#include <stack>

int main() {
	 std::string s;
	 std::cin >> s;

     std::stack<char> st_char;
     std::stack<int> st_pos;
     for(int i = 0; i < s.length(); i++) {
         if(!st_char.empty() && st_char.top() == '(' && s[i] == ')') {
             std::cout << st_pos.top() + 1 << ' ' << i + 1 << std::endl;
             st_char.pop();
             st_pos.pop();
         } else {
             st_char.push(s[i]);
             st_pos.push(i);
         }
     }

	// int n, m;
	// std::cin >> n >> m;
	// int as[n];
	// for(int i = 0; i < n; i++) {
	// 	std::cin >> as[i];
	// }


}

