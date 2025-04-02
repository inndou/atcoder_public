#include <iostream>
#include <vector>

int main() {
    int n;
    std::cin >> n;

    long ans = 1;
    for (int i = 1; i <= n; i++) {
        ans *= i;
    }

    std::cout << ans << std::endl;
}
