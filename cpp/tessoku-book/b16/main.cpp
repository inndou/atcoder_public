#include <vector>
#include <iostream>
#include <limits>
#include <cstdlib>
#include <set>
#include <stack>

int main() {
    int n;
    std::cin >> n;

    std::vector<long> hs(n);
    for (int i = 0; i < n; i++) {
        std::cin >> hs[i];
    }
    std::vector<long> dps(n + 1, std::numeric_limits<int>::max());
    dps[0] = 0;
    for (int i = 1; i < n; i++) {
        dps[i] = std::min(dps[i], dps[i - 1] + std::labs(hs[i] - hs[i - 1]));
        if (i >= 2) {
            dps[i] = std::min(dps[i], dps[i - 2] + std::labs(hs[i] - hs[i - 2]));
        }
    }

    // std::cout << dps[n - 1] << std::endl;
    std::stack<int> stack;
    for (int i = n - 1; i >= 0;) {
        // std::cout << i + 1 << std::endl;
        stack.push(i + 1);
        if (std::labs(dps[i] - dps[i - 2]) == std::labs(hs[i] - hs[i - 2])) {
            i -= 2;
        } else {
            i--;
        }
    }

    std::cout << stack.size() << std::endl;
    while (!stack.empty()) {
        std::cout << stack.top();
        stack.pop();
        if (!stack.empty()) {
            std::cout << ' ';
        }
    }
    std::cout << std::endl;
}
