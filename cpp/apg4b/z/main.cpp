
#include <algorithm>
#include <iostream>
#include <tuple>
#include <vector>

int main() {
    int n;
    std::cin >> n;

    std::vector<std::pair<int, int>> maps(n);
    for(int i = 0; i < n; i++) {
        int a, b;
        std::cin >> a >> b;

        maps.at(i) = std::pair<int, int>(b, a);
    }

    sort(maps.begin(), maps.end());

    for(int i = 0; i < n; i++) {
        int a, b;
        std::tie(b, a) = maps.at(i);
        std::cout << a << ' ' << b << std::endl;
    }
}

