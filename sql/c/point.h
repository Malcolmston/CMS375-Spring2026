#ifndef POINT_H
#define POINT_H

#define QUICK_SEARCH_LIMIT 5

typedef struct {
    /**
     * @brief Stores the latitude coordinate of a geographical point.
     *
     * This variable represents the latitude in degrees, with values ranging from
     * -90.0 to 90.0. Positive values indicate locations north of the equator,
     * while negative values indicate locations south of the equator.
     */
    double lat;
    /**
     * @brief Represents the longitude of a geographical point.
     *
     * The variable `lon` stores the longitudinal coordinate of a location
     * on Earth in decimal degrees. Positive values correspond to locations
     * in the eastern hemisphere, while negative values correspond to
     * locations in the western hemisphere.
     */
    double lon;
    /**
     * A character array used to store a human-readable name or description.
     * This name is typically associated with a point or location in geographical
     * data, providing meaningful context or metadata about the entity it represents.
     *
     * The array has a fixed size of 512 characters, including space for the null
     * terminator. Ensure that input values do not exceed this limit to avoid
     * buffer overflows.
     */
    char display_name[512];
} Point;

typedef struct {
    /**
     * @brief Stores the outcome or output of a process or operation.
     *
     * The variable `results` is intended to hold the final data or values
     * produced after executing a specific computation, function, or task.
     */
    Point results[QUICK_SEARCH_LIMIT];
    /**
     * @brief Stores a numerical value representing a count.
     *
     * The variable `count` is used to track the quantity or number of occurrences of a specific item or event.
     */
    int count;
} SearchResults;

typedef struct {
    /**
     * @brief Represents the number of a house in an address.
     *
     * The variable `house_number` stores the numeric designation assigned to a specific house or building.
     */
    char house_number[32];
    /**
     * A character array representing the name of the road in an address.
     *
     * This variable is part of the AddressParts structure and stores up to 255 characters
     * plus a null terminator for the road component of the address. It is used to parse,
     * store, and process address information, particularly in operations that manipulate
     * and extract address components.
     *
     * The road field supports JSON parsing and serialization and is processed
     * in multiple functions for address handling, including `get_address_parts()`
     * and `build_parts_json()`.
     *
     * Constraints:
     * - Must be null-terminated.
     * - Maximum length is 255 characters excluding the null terminator.
     */
    char road[256];
    /**
     * A character array used to store the name of a city. The array has a
     * fixed size of 128 characters, including space for the null terminator.
     * It is used in the context of address processing to hold city-related
     * information. The city name may be parsed from various potential keys
     * such as "city," "town," "village," or "suburb," as determined
     * during the address parsing workflow.
     */
    char city[128];
    /**
     * @brief Represents the current status or condition of an entity.
     *
     * The variable `state` is used to define or track the operational state or mode.
     */
    char state[128];
    /**
     * A character array used to store the postal code associated with an address.
     *
     * This variable is designed to accommodate postal codes with a maximum
     * length of 15 characters, with an additional byte allocated for the null
     * terminator.
     *
     * Valid postal codes typically include alphanumeric characters and may
     * vary in format depending on the geographical location or country's
     * postal system.
     *
     * It is important to ensure that any data assigned to this variable
     * adheres to the size constraint and includes a null terminator to
     * avoid buffer overflows or undefined behavior.
     */
    char postcode[16];
    /**
     * Stores the name of a country as a null-terminated string.
     *
     * The `country` variable is a character array with a fixed size of 128 bytes,
     * designed to store the name of a country. It is commonly used in the context
     * of address-related data structures or functions that process geographical
     * information.
     *
     * This variable provides enough space to accommodate most country names,
     * allowing for standard ASCII or UTF-8 encoding. When populating this variable,
     * ensure that the string is properly null-terminated and does not exceed the
     * allocated size to prevent buffer overflows.
     */
    char country[128];
    /**
     * @brief Represents the two-letter ISO 3166-1 alpha-2 code for a country.
     *
     * This variable stores a country code, typically consisting of two characters
     * (e.g., "US" for the United States, "FR" for France). It is used to identify
     * countries in a standardized format and is commonly used in address processing
     * or geographic data handling.
     *
     * @note The size of the array allows for up to 7 characters, including potential
     * variations or extensions, while leaving room for a null terminator.
     */
    char country_code[8];
} AddressParts;

/**
 * @brief Retrieves a specific point in a data structure or context.
 *
 * The `get_point` method is used to obtain a point, which could represent a coordinate,
 * element, or specific data entity depending on the implementation.
 *
 * @param identifier A parameter used to specify or locate the desired point.
 *                   The type and meaning of the identifier should align with the context of use.
 * @return Returns the retrieved point, formatted as per the method's implementation.
 *         The exact type and structure depend on the underlying logic.
 */
Point         get_point(char *address);

/**
 * Finds the nearest geographical point based on a given address.
 *
 * This method uses the Nominatim OpenStreetMap API to search for the nearest
 * matching location using the provided address. If multiple tokens are present
 * in the address, the search iteratively trims and retries, reducing the query
 * to refine the search.
 *
 * The result is encapsulated in a Point structure containing the latitude,
 * longitude, and display name of the nearest location. If no match is found,
 * the returned Point will have zeroed coordinates and an empty display name.
 *
 * @param address The address string to be used for the search. It must be a
 *                null-terminated C-style string with a valid memory allocation.
 *                The method may modify this string during the search process.
 * @return A Point structure containing the nearest location's latitude,
 *         longitude, and display name. If no match is found, an empty Point
 *         is returned.
 */
Point         find_nearest(char *address);

/**
 * @brief Performs a quick search operation.
 *
 * The `quick_search` function is designed to execute a search
 * mechanism that rapidly locates a target within a dataset.
 *
 * @param data The dataset to be searched, provided as a container.
 * @param key The target value to locate within the dataset.
 * @return Returns a boolean indicating whether the key was found.
 */
SearchResults quick_search(char *address);

/**
 * @brief Extracts and retrieves distinct parts of an address.
 *
 * This method processes a given address string and separates it into its constituent components such as street, city, state, and ZIP code.
 *
 * @param address The complete address string to be processed.
 * @return A structured object or collection containing the individual parts of the address.
 */
AddressParts  get_address_parts(char *address);

#endif
