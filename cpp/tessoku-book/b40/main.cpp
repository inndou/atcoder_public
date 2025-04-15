#include <iostream>
#include <vector>

int main() {
	 int n;
	 std::cin >> n;
	// int n, m;
	// std::cin >> n >> m;
	 int as[n];
	 for(int i = 0; i < n; i++) {
	 	std::cin >> as[i];
	 }

     std::vector<long> last_digits(100, 0);
     for(int i = 0; i < n; i++) {
         long last_digit = as[i] % 100;
         last_digits[last_digit] += 1;
     }

    long long ans = 0;
    for (int i = 1; i <= 49; i++) {
        int j = 100 - i;
        ans += last_digits[i] * last_digits[j];
    }
    ans += (last_digits[0] - 1) * last_digits[0] / 2;
    ans += (last_digits[50] - 1) * last_digits[50] / 2;

    std::cout << ans << std::endl;
}

