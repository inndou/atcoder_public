#include <iostream>
#include <limits>

int main()
{
    int n;
    std::cin >> n;
    int as[n - 1];
    for(int i = 0; i < n - 1; i++)
    {
        std::cin >> as[i];
    }
    int bs[n - 2];
    for(int i = 0; i < n - 2; i++)
    {
        std::cin >> bs[i];
    }

    int dists[n + 1];
    for(int i = 0; i <= n; i++)
    {
        dists[i] = std::numeric_limits<int>::max();
    }
    dists[0] = 0;
    for(int i = 1; i < n; i++)
    {
        // 2
        dists[i] = std::min(dists[i], dists[i - 1] + as[i - 1]);

        // 3
        if(i >= 2)
        {
            dists[i] = std::min(dists[i], dists[i - 2] + bs[i - 2]);
        }
    }

    std::cout << dists[n - 1] << std::endl;
}
















