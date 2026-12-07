import sys
import os

if len(sys.argv) < 3:
    print("Usage: python docx2pdf_converter.py <docx_input> <pdf_output>")
    sys.exit(1)

docx_input = sys.argv[1]
pdf_output = sys.argv[2]

if not os.path.exists(docx_input):
    print(f"Error: Input DOCX file does not exist: {docx_input}")
    sys.exit(1)

try:
    from docx2pdf import convert
    convert(docx_input, pdf_output)
    if os.path.exists(pdf_output):
        print("CONVERSION_SUCCESS")
        sys.exit(0)
    else:
        print("Error: Output PDF file was not created.")
        sys.exit(1)
except Exception as e:
    print(f"Conversion Exception: {str(e)}")
    sys.exit(1)
