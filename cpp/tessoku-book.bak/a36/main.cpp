#include <iostream>

int main()
{
    int n, k;
    std::cin >> n >> k;

    if(k >= 2 * n - 2 && k % 2 == 0)
    {
        std::cout << "Yes" << std::endl;
        return 0;
    }
    std::cout << "No" << std::endl;
}


