#include <vector>
#include <iostream>
#include <limits>

int main() {
    int n, k;
    std::cin >> n >> k;

    std::vector<long long> as(n);
    for (int i = 0; i < n; i++) {
        std::cin >> as[i];
    }
    long long ans = 0;
    int j = 0;
    long long sum_max = std::numeric_limits<int>::min();
    long long sum = 0;
    for (int i = 0; i < n; i++) {
        if (i != 0) {
            sum -= as[i - 1];
            // if (i != j) {
                ans += j - i;
            // }
        }

        while (j < n && sum + as[j] <= k) {
            sum += as[j];
            j++;
            ans++;
        }

        sum_max = std::max(sum_max, sum);
    }

    std::cout << ans << std::endl;
}
