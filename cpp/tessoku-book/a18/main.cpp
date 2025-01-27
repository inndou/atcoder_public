#include <iostream>
#include <vector>

int main() {
    int n, s;
    std::cin >> n >> s;
    int as[n];
    for(int i = 0; i < n; i++) std::cin >> as[i];

    // std::vector dists[n][10000 * 60];
    std::vector<std::vector<bool>> dists(n + 1, std::vector<bool>(n * 10000, false));
    dists[0][0] = true;

    for(int i = 1; i <= n; i++)
    {
        for(int j = 0; j < n * 10000; j++)
        {
            if(dists[i - 1][j] == true)
            {
                // 追加あり
                dists[i][j + as[i - 1]] = true;

                // 追加なし
                dists[i][j] = true;
            }
        }
    }

    for(int i = 1; i < n * 10000; i++)
    {
        if(dists[n][i] == true && i == s)
        {
            std::cout << "Yes" << std::endl;
            return 0;
        }
    }
    std::cout << "No" << std::endl;
}
