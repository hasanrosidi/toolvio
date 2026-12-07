import sys
import os

if len(sys.argv) < 3:
    print("Usage: python pdf2docx_converter.py <pdf_input> <docx_output>")
    sys.exit(1)

pdf_input = sys.argv[1]
docx_output = sys.argv[2]

if not os.path.exists(pdf_input):
    print(f"Error: Input PDF file does not exist: {pdf_input}")
    sys.exit(1)

try:
    from pdf2docx import Converter
    cv = Converter(pdf_input)
    cv.convert(docx_output, start=0, end=None)
    cv.close()
    if os.path.exists(docx_output):
        print("CONVERSION_SUCCESS")
        sys.exit(0)
    else:
        print("Error: Output DOCX file was not created.")
        sys.exit(1)
except Exception as e:
    print(f"Conversion Exception: {str(e)}")
    sys.exit(1)
