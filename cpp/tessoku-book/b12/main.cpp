#include <cmath>
#include <iostream>

int main() {
    long long n;
    std::cin >> n;
    n = n * 1000000;

    long long ok = -1;
    long long ng = n + 1;
    while (ng - ok > 1) {
        long long mid = (ok + ng) / 2;
        long long hoge = mid * (std::pow(mid, 2) + 1);
        if(hoge <= n) {
            ok = mid;
        } else {
            ng = mid;
        }
    }

    float ans = static_cast<float>(ok) / 1000000;
    std::cout << ans << std::endl;
}
