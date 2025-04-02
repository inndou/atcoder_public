#include <iostream>

int main()
{
    int n, q;
    std::cin >> n >> q;

    std::string s;
    std::cin >> s;

    for(int i = 0; i < q; i++)
    {
        int a, b, c, d;
        std::cin >> a >> b >> c >> d;

        std::string sa = s.substr(a - 1, b - a + 1);
        std::string sc = s.substr(c - 1, d - c + 1);
        if(sa == sc)
        {
            std::cout << "Yes" << std::endl;
        } else
        {
            std::cout << "No" << std::endl;
        }
    }

}