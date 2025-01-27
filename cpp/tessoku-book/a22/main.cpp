#include <iostream>
#include <vector>

int main()
{
    int n;
    std::cin >> n;
    int as[n - 1], bs[n - 1];
    for(int i = 0; i < n - 1; i++) std::cin >> as[i];
    for(int i = 0; i < n - 1; i++) std::cin >> bs[i];

    std::vector<int> dists(n, -1);
    dists[0] = 0;
    for(int i = 0; i < n - 1; i++)
    {
        if(dists[i] >= 0)
        {
            // a
            dists[as[i] - 1] = std::max(dists[i] + 100, dists[as[i] - 1]);
            // b
            dists[bs[i] - 1] = std::max(dists[i] + 150, dists[bs[i] - 1]);
        }
    }

    std::cout << dists[n - 1] << std::endl;
}