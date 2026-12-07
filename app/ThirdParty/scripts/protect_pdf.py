import sys
import os

if len(sys.argv) < 4:
    print("Usage: python protect_pdf.py <pdf_input> <pdf_output> <password>")
    sys.exit(1)

pdf_input = sys.argv[1]
pdf_output = sys.argv[2]
password = sys.argv[3]

if not os.path.exists(pdf_input):
    print(f"Error: Input PDF file does not exist: {pdf_input}")
    sys.exit(1)

try:
    import fitz  # PyMuPDF
    doc = fitz.open(pdf_input)
    
    # Encrypt PDF with AES-256 bit encryption
    doc.save(
        pdf_output,
        encryption=fitz.PDF_ENCRYPT_AES_256,
        user_pw=password,
        owner_pw=password,
        permissions=fitz.PDF_PERM_ACCESSIBILITY | fitz.PDF_PERM_PRINT
    )
    doc.close()

    if os.path.exists(pdf_output) and os.path.getsize(pdf_output) > 0:
        print("PROTECT_PDF_SUCCESS")
        sys.exit(0)
    else:
        print("Error: Output protected PDF file was not created.")
        sys.exit(1)
except Exception as e:
    print(f"Exception: {str(e)}")
    sys.exit(1)
