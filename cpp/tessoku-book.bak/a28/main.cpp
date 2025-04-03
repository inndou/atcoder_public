#include <iostream>

int main() {
    int n;
    std::cin >> n;

    long ans = 0;
    for(int i = 0; i < n; i++)
    {
        char t;
        int a;
        std::cin >> t >> a;

        if(t == '+')
        {
            ans = (ans + a);
        } else if(t =='-')
        {
            ans = (ans - a);
        } else
        {
            ans = (ans * a);
        }
        std::cout << ans % 10000 << std::endl;
    }

}

