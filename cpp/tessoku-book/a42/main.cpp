#include <iostream>
#include <tuple>
#include <vector>

int main()
{
    int n, k;
    std::cin >> n >> k;

    std::vector<std::pair<int, int>> abs(n);
    for(int i = 0; i < n; i++)
    {
        int a, b;
        std::cin >> a >> b;

        abs.at(i) = std::make_pair(a, b);
    }

    int ans_max = 0;
    for(int i = 0; i < 100 - k; i++)
    {
        for(int j = 0; j < 100 - k; j++)
        {
            int ans = 0;
            for(int l = 0; l < n; l++)
            {
                int a, b;
                std::tie(a, b) = abs.at(l);
                if(i <= a && a <= i + k && j <= b && b <= j + k)
                {
                    ans++;
                }
            }

            ans_max = std::max(ans_max, ans);
        }
    }

    std::cout << ans_max << std::endl;
}
