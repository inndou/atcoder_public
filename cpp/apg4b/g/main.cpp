
#include <iostream>


int main() {
	int a, b ;
	std::string op;
	std::cin >> a >> op >> b;

	int ans;
	if( op == "+") {
		ans = a + b;
	} else if(op == "-") {
		ans = a - b;
	} else if(op == "*") {
		ans = a * b;
	} else if(op == "/") {
		if(b == 0) {
			std::cout << "error" << std::endl;
			return 0;
		} else {
			ans = a / b;
		}
	} else {
		std::cout << "error" << std::endl;
		return 0;
	}
	std::cout << ans << std::endl;
	return 0;
}

