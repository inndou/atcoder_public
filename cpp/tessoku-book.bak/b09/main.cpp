#include <algorithm>
#include <iostream>
#include <vector>

int main() {
    int n;
    std::cin >> n;
    std::vector<int> as(n);
    for (int i = 0; i < n; i++) {
        std::cin >> as[i];
    }
    std::sort(as.begin(), as.end());

    int q;
    std::cin >> q;
    for (int i = 0; i < q; i++) {
        int x;
        std::cin >> x;

        int ng = -1;
        int ok = n + 1;
        while (ok - ng > 1) {
            int mid = (ok + ng) / 2;
            if (x <= as[mid]) {
                ok = mid;
            } else {
                ng = mid;
            }
        }
        if (ok > n) {
            std::cout << (n) << std::endl;
        } else {
            std::cout << (ok) << std::endl;
        }
    }
}
