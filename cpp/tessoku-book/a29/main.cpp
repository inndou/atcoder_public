
#include <iostream>
#include <cmath>
#include <limits>

int main()
{
    long a, b;
    std::cin >> a >> b;


    long ans = 1;
    for(int i = 0; i < b; i++)
    {
        // ans = ans * a % 1000000007;
        ans = std::pow(a, b) % 100000;
    }
    std::cout << ans << std::endl;
}

