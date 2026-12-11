def valid_request(value):
    return type(value) in (int, float) and 1 <= value <= 100 and int(value) == value


def valid_stock(value):
    return type(value) in (int, float) and 0 <= value <= 100 and int(value) == value
