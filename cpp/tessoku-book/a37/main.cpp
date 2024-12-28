#include <iostream>
#include <vector>

int main()
{
    int n, m, b;
    std::cin >> n >> m >> b;
    std::vector<int> as(101);
    for(int i = 0; i < n; i++)
    {
        int a;
        std::cin >> a;
        as.at(a)++;
    }

    std::vector<int> cs(101);
    for(int i = 0; i < m; i++)
    {
        int c;
        std::cin >> c;
        cs.at(c)++;
    }

    long long ans = 0;
    for(int i = 0; i <= 100; i++)
    {
        for(int j = 0; j <= 100; j++)
        {
            ans += (i + b + j) * as.at(i) * cs.at(j);
        }
    }
    std::cout << ans << std::endl;
}


