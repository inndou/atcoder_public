#include <iostream>

int main() {
	 int n;
	 std::cin >> n;
	// int n, m;
	// std::cin >> n >> m;
	// int as[n];
	// for(int i = 0; i < n; i++) {
	// 	std::cin >> as[i];
	// }
    int mod = 1000000007;
    int ans;
    int ans_pre2 = 1;
    int ans_pre1 = 1;
    for(int i = 3; i <= n ; i++) {
        ans = (ans_pre1 + ans_pre2) % mod;
        ans_pre2 = ans_pre1;
        ans_pre1 = ans;
    }

    std::cout << ans << std::endl;
}

