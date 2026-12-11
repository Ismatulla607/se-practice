# Frozen contract: StockCheck
One read-only feature: decide whether a fictional inventory request can be fulfilled.
Inputs: requested units (numeric integer 1–100) and available stock (numeric integer 0–100). Empty, strings, booleans, fractions and out-of-range values are not valid integers. UI converts numeric text to a number; nonnumeric text stays text.
Rules: validate request first; return INVALID_REQUEST if invalid. Then validate stock; return STOCK_UNAVAILABLE if missing or invalid. Otherwise return AVAILABLE if requested <= stock; INSUFFICIENT otherwise. No inventory is modified. Repeated inputs produce the same result. Output is exactly one status string.
T7 repeats T1, with no inventory mutation. T8 tests actual absent stock rather than a mocked infrastructure failure.
