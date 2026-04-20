cmake_minimum_required(VERSION 3.20)
project(geocode C)

set(CMAKE_C_STANDARD 11)

find_package(CURL REQUIRED)

# Standalone test binary
add_executable(geocode main.c point.c)
target_link_libraries(geocode PRIVATE CURL::libcurl)

# MySQL UDF shared library — uses bundled stub headers; no MySQL libs needed at link time
add_library(addr_to_point MODULE point.c udf.c)
target_include_directories(addr_to_point PRIVATE ${CMAKE_SOURCE_DIR}/include)
target_link_libraries(addr_to_point PRIVATE CURL::libcurl)
set_target_properties(addr_to_point PROPERTIES PREFIX "")
