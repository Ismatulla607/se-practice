import argparse
from logic import decide


def parse_input(text):
    if text == '':
        return None
    try:
        return float(text)
    except ValueError:
        return text


def main():
    parser = argparse.ArgumentParser(description='StockCheck — fictional stock availability')
    parser.add_argument('request')
    parser.add_argument('stock')
    args = parser.parse_args()
    print(decide(parse_input(args.request), parse_input(args.stock)))


if __name__ == '__main__':
    main()
