#include <iostream>
#include <limits>
#include <map>
#include <queue>

int main() {
    int n;
    std::cin >> n;
    std::vector<int> as(n);
    std::map<int, int> dists;
    for(int i = 0; i < n; i++) {
        int a;
        std::cin >> a;
        if(dists.count(a)) {
            dists.at(a) += 1;
        } else {
            dists[a] = 1;
        }
    }

    int max = std::numeric_limits<int>::min();
    std::string ans;
    for(std::pair<int, int> key_value: dists) {
        if(max <= key_value.second) {
            ans = std::to_string(key_value.first);
        }
        max = std::max(max, key_value.second);
    }

    std::cout << ans << ' ' << std::to_string(max) << std::endl;
}













