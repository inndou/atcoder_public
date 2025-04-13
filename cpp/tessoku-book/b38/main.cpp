#include <iostream>
#include <vector>
// #include <cmath>

int main() {
	 int n;
	 std::cin >> n;
	 std::string s;
	 std::cin >> s;
	// int n, m;
	// std::cin >> n >> m;
	// int as[n];

     std::vector<int> a_mins(n, 1);
     std::vector<int> b_mins(n, 1);
     int cnt_cur = 1;
     for (int i = 0; i < n - 1; i++) {
         if (s[i] == 'A') {
             a_mins[i + 1] = cnt_cur + 1;
         } else {
             a_mins[i + 1] = 1;
         }
         cnt_cur = a_mins[i + 1];
     }

     cnt_cur = 1;
     for (int i = n - 1; i >= 1; i--) {
         if (s[i - 1] == 'B') {
             b_mins[i - 1] = cnt_cur + 1;
         } else {
             b_mins[i - 1] = 1;
         }
         cnt_cur = b_mins[i - 1];
     }

    int ans = 0;
    for (int i = 0; i < n; i++)
    {
        ans += std::max(a_mins[i], b_mins[i]);
    }

     std::cout << ans << std::endl;
}

