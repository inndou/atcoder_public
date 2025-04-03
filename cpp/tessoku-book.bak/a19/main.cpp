# include  <iostream>
# include  <vector>
# include  <tuple>


int main()
{
    int n, w_max;
    std::cin >> n >> w_max;
    std::vector<std::pair<int, int>> wvs(n);
    for(int i = 0; i < n; i++) {
        int w, v;
        std::cin >> w >> v;
        wvs.at(i) = std::make_pair(w, v);
    }

    std::vector<std::vector<long>> dps(n + 1, std::vector<long>(100000, -1));
    dps[0][0] = 0;
    for(int i = 1; i <= n; i++) {
        int v, w;
        std::tie(w, v) = wvs[i - 1];
        for(int j = 0; j <= 100000; j++) {
            if(dps[i - 1][j] >= 0) {
                // 追加あり
                if(j + w <= w_max)
                {
                    dps[i][j + w] = std::max(dps[i - 1][j] + v, dps[i][j + w]);
                }

                // 追加なし
                dps[i][j] = std::max(dps[i - 1][j], dps[i][j]);
            }
        }
    }
    long ans = 0;
    for(int i = 0; i <= 100000; i++) {
        // w
        if(dps[n][i] > 0)
        {
            ans = std::max(ans, dps[n][i]);
        }
    }
    std::cout << ans << std::endl;
}



