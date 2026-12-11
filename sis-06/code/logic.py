from validation import valid_request, valid_stock


def decide(request, stock):
    if not valid_request(request):
        return 'INVALID_REQUEST'
    if not valid_stock(stock):
        return 'STOCK_UNAVAILABLE'
    return 'AVAILABLE' if request <= stock else 'INSUFFICIENT'
