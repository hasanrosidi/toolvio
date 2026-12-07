import sys
import os

if len(sys.argv) < 3:
    print("Usage: python compress_pdf.py <pdf_input> <pdf_output> [compression_level]")
    sys.exit(1)

pdf_input = sys.argv[1]
pdf_output = sys.argv[2]
level = sys.argv[3] if len(sys.argv) > 3 else "recommended"

if not os.path.exists(pdf_input):
    print(f"Error: Input PDF file does not exist: {pdf_input}")
    sys.exit(1)

try:
    import fitz  # PyMuPDF

    doc = fitz.open(pdf_input)
    
    # Enable aggressive garbage collection and stream compression
    # garbage=4: remove unused objects, compact streams, merge duplicate objects
    # deflate=True: compress uncompressed streams
    doc.save(
        pdf_output,
        garbage=4,
        deflate=True,
        clean=True
    )
    doc.close()

    if os.path.exists(pdf_output) and os.path.getsize(pdf_output) > 0:
        print("COMPRESS_PDF_SUCCESS")
        sys.exit(0)
    else:
        print("Error: Output compressed PDF file was not created.")
        sys.exit(1)

except Exception as e:
    print(f"Exception: {str(e)}")
    sys.exit(1)
