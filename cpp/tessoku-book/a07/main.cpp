
#include <iostream>
#include <vector>

int main() {
    int d, n;
    std::cin >> d >> n;

    std::vector<int> dists(d, 0);
    for(int i = 0; i < n; i++)
    {
        int l, r;
        std::cin >> l >> r;
        for(int j = l - 1; j < r; j++)
        {
            dists[j]++;
        }
    }

    for(int i = 0; i < d; i++)
    {
        std::cout << dists[i] << std::endl;
    }
}




