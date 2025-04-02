
#include <iostream>
#include <vector>
#include <tuple>
#include <algorithm>

int main()
{
    int n;
    std::cin >> n;

    std::vector<std::pair<int, int>> dists(n);
    for(int i = 0; i < n; i++)
    {
        int l, r;
        std::pair<int, int> lrs;
        std::cin >> l >> r;
        lrs = std::make_pair(r, l);
        dists.at(i) = lrs;
    }

    std::sort(dists.begin(), dists.end());
    // std::reverse(dists.begin(), dists.end());

    // TODO hash
    int ans = 0;
    int time_pre = 0;
    for(int i = 0; i < n; i++)
    {
        int l, r;
        std::tie(r, l) = dists.at(i);
        while(time_pre > l && i < n)
        {
            std::tie(r, l) = dists.at(i);
            i++;
        }
        if(time_pre <= l)
        {
            ans++;
            time_pre = r;
        }
    }

    std::cout << ans << std::endl;
}