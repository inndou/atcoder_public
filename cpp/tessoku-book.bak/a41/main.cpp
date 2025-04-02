#include <iostream>

int main()
{
    int n;
    std::cin >> n;

    std::string s;
    std::cin >> s;
    int cnt = 0;
    char char_pre = 'a';
    for(int i = 0; i < n; i++)
    {
        char char_cur = s[i];
        if(char_cur == char_pre)
        {
            cnt++;
            if(cnt >= 2)
            {
                std::cout << "Yes" << std::endl;
                return 0;
            }
        } else
        {
            cnt = 0;
        }
        char_pre = char_cur;
    }

    std::cout << "No" << std::endl;
    return 0;
}

