#include <vector>
#include <iostream>

int main() {
    int n, s;
    std::cin >> n >> s;


    std::vector<long> as(n);
    int num_max = 0;
    for (int i = 0; i < n; i++) {
        std::cin >> as[i];
        num_max += as[i];
    }
    num_max = std::max(num_max, s);

    std::vector<std::vector<std::vector<int> > > dps(
        n + 1,
        std::vector<std::vector<int> >(num_max + 1, std::vector<int>())
    );
    dps[0][0].push_back(-1);

    for (int i = 1; i <= n; i++) {
        for (int j = 0; j < num_max; j++) {
            // give
            if (dps[i - 1][j].empty()) {
                continue;
            }
            if (dps[i][j + as[i - 1]].empty()) {
                // 追加あり
                dps[i][j + as[i - 1]] = dps[i - 1][j];
                dps[i][j + as[i - 1]].push_back(i);
            }
            if (dps[i][j].empty()) {
                // 追加なし
                dps[i][j] = dps[i - 1][j];
            }
        }
    }

    if (dps[n][s].empty()) {
        std::cout << -1 << std::endl;
        return 0;
    } else {
        std::cout << dps[n][s].size() - 1 << std::endl;
    }

    for (int i = 1; i < dps[n][s].size(); i++) {
        std::cout << dps[n][s][i];
        if (i != n) {
            std::cout << " ";
        }
    }
    std::cout << std::endl;
}
