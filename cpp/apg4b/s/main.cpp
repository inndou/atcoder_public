#include <iostream>
#include <vector>


int main() {
    int n, s;
    std::cin >> n >> s;

    std::vector<int> as(n), ps(n);
    for(int i = 0; i < n; i++) {
        std::cin >> as.at(i);
    }
    for(int i = 0; i < n; i++) {
        std::cin >> ps.at(i);
    }

    // TODO キーとバリューのループ
    int ans = 0;
    for(int i: as) {
        for(int j: ps) {
            if(i + j == s) {
                ans++;
            }
        }
    }

    std::cout << ans << std::endl;
}











