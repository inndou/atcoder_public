cmake_minimum_required(VERSION 3.29)
project(atcoder)

set(CMAKE_CXX_STANDARD 17)
set(CMAKE_CXX_STANDARD_REQUIRED ON)

add_executable(atcoder
        cpp/abc002/a/main.cpp
)
target_include_directories(atcoder
        PRIVATE
        ${PROJECT_SOURCE_DIR}
)


