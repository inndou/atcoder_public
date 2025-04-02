#include <iostream>

int main()
{
    int d, n;
    std::cin >> d >> n;

    int dists[d];
    for(int i = 0; i < d; i++)
    {
        dists[i] = 24; // TODO 初期稼働する
    }
    for(int i = 0; i < n; i++)
    {
        int l, r, h;
        std::cin >> l >> r >> h;

        for(int j = l; j <= r; j++)
        {
            if(dists[j - 1] == 0)
            {
                dists[j - 1] = h;
            } else
            {
                dists[j - 1] = std::min(dists[j - 1], h);
            }
        }
    }

    int ans = 0;
    for(int i = 0; i < d; i++)
    {
        ans += dists[i];
    }

    std::cout << ans << std::endl;
}
