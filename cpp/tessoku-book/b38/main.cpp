#include <iostream>

int main() {
	 int n;
	 std::cin >> n;
	 std::string s;
	 std::cin >> s;
	// int n, m;
	// std::cin >> n >> m;
	// int as[n];
     char char_pre = 'C';
     int char_len = 1;
     int ans = 0;
//     std::cout << n << std::endl;
	 for(int i = 0; i < n; i++) {
        if(i == n - 1) {
            char_len++;
            int plus;
            plus = char_len * (char_len + 1) / 2;
            ans += plus;
            break;
        }

         if(s[i] == char_pre) {
             char_len++;
         } else {
             if(i != 0) {
                 int plus;
                 if(s[i - 1] == 'A') {
                     plus = char_len * (char_len + 1) / 2;
                 } else {
                     plus = char_len + char_len * (char_len + 1) / 2;
                 }
                 ans += plus;
             }
             char_len = 1;
         }
         char_pre = s[i];
	 }

     std::cout << ans << std::endl;
}

