# StockCheck — Python
Python 3.10+; no third-party packages. From sis-06:

```bash
python3 code/output.py 5 12
python3 code/output.py 5 ''
python3 tests/run_code.py
python3 code/app.py
```

The GUI requires Tk (on macOS use a Python installation with Tk support); the CLI and tests do not. No network or persistent storage. `validation.py` checks domain inputs, `logic.py` decides, `output.py` provides CLI parsing and output, `app.py` presents a desktop UI. The tool does not change stock.
