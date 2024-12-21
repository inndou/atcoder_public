#include <iostream>

bool isPrime(int n)
{
    for(int i = 2; i * i <= n; i++)
    {
        if(n % i == 0)
        {
            return false;
        }
    }
    return true;
}

int main()
{
    int q;
    std::cin >> q;
    for(int i = 0; i < q; i++)
    {
        int x;
        std::cin >> x;

        if(isPrime(x) == true)
        {
            std::cout << "Yes" << std::endl;
        } else
        {
            std::cout << "No" << std::endl;
        }
    }
}