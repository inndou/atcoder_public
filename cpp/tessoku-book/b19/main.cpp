#include <vector>
#include <iostream>
#include <tuple>
#include <limits>

int main() {
    int n, w_max;
    std::cin >> n >> w_max;
    int v_max = n * 1000;

    std::vector<std::pair<int, int>> wvs(n, std::pair<int, int>());
    for (int i = 0; i < n; i++) {
        int w, v;
        std::cin >> w >> v;
        wvs.at(i) = std::pair<int, int>(w, v);
    }

    std::vector<std::vector<int>> dps(n + 1, std::vector<int>(v_max + 1, std::numeric_limits<int>::max()));
    dps[0][0] = 0;
    for (int i = 1; i <= n; i++) { // take
        int w_cur, v_cur;
        std::tie(w_cur, v_cur) = wvs[i - 1];
        for (int v = 0; v <= v_max; v++) { // give
            if(dps[i - 1][v] == std::numeric_limits<int>::max()) {
                continue;
            }

            // 追加なし
            dps[i][v] = std::min(dps[i][v], dps[i - 1][v]);
            // 追加あり
            if(dps[i - 1][v] + w_cur <= w_max) {
                dps[i][v + v_cur] = std::min(dps[i][v + v_cur] , dps[i - 1][v] + w_cur);
            }
        }
    }

    int ans = std::numeric_limits<int>::min();
    for (int i = 0; i <= v_max; i++) {
        if(dps[n][i] == std::numeric_limits<int>::max()) {
            continue;
        }
        ans = std::max(ans, i);
    }

    std::cout << ans << std::endl;
}
