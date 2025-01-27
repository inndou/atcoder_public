#include <bitset>
#include <iostream>
#include <vector>

int main()
{
    int n, m;
    std::cin >> n >> m;

    // std::vector<std::vector<int>> as(n);
    std::vector<std::bitset<3>> as(m);
    for(int i = 0; i < m; i++) {
        std::string tmp = "";
        for(int j = 0; j < n; j++) {
            char c;
            std::cin >> c;
            tmp = tmp + c;
        }
        std::bitset<3> bit(tmp);
        as[i] = bit;
    }

    std::vector<std::vector<int>> dists(n + 1, std::vector<int>(1 << n, -1));
    dists[0][0] = 0;
    for(int i = 1; i <= n; i++) {
        for(int j = 0; j < 1 << n; j++) { // n // n_bit // bit
            // 追加あり
            dists[i][j | (1 << i) - 1] =  std::max(dists[i][i | (1 << i) - 1], dists[i - 1][j] | static_cast<int>(as[i - 1].to_ulong()));

            // 追加なし
            dists[i][j] =  std::max(dists[i][j], dists[i - 1][j]);
        }
    }
}