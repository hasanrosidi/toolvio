import sys
import os

if len(sys.argv) < 3:
    print("Usage: python unlock_pdf.py <pdf_input> <pdf_output> [password]")
    sys.exit(1)

pdf_input = sys.argv[1]
pdf_output = sys.argv[2]
password = sys.argv[3] if len(sys.argv) > 3 else ""

if not os.path.exists(pdf_input):
    print(f"Error: Input PDF file does not exist: {pdf_input}")
    sys.exit(1)

try:
    import fitz  # PyMuPDF

    doc = fitz.open(pdf_input)
    
    if doc.is_encrypted:
        unlocked = doc.authenticate(password)
        if not unlocked:
            print("Error: Invalid password provided for PDF decryption.")
            sys.exit(1)

    # Save unencrypted version without encryption flags
    doc.save(pdf_output, encryption=fitz.PDF_ENCRYPT_NONE)
    doc.close()

    if os.path.exists(pdf_output) and os.path.getsize(pdf_output) > 0:
        print("UNLOCK_PDF_SUCCESS")
        sys.exit(0)
    else:
        print("Error: Output unlocked PDF file was not created.")
        sys.exit(1)

except Exception as e:
    print(f"Exception: {str(e)}")
    sys.exit(1)
