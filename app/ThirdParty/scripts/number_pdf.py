import sys
import os

if len(sys.argv) < 3:
    print("Usage: python number_pdf.py <pdf_input> <pdf_output> [position] [format]")
    sys.exit(1)

pdf_input = sys.argv[1]
pdf_output = sys.argv[2]
position = sys.argv[3] if len(sys.argv) > 3 else "bottom_center"
number_format = sys.argv[4] if len(sys.argv) > 4 else "page_x_of_y"

if not os.path.exists(pdf_input):
    print(f"Error: Input PDF file does not exist: {pdf_input}")
    sys.exit(1)

try:
    import fitz  # PyMuPDF

    doc = fitz.open(pdf_input)
    total_pages = len(doc)

    for i, page in enumerate(doc, start=1):
        rect = page.rect
        
        if number_format == "simple":
            text = f"{i}"
        else:
            text = f"Page {i} of {total_pages}"

        # Determine coordinates based on position
        if position == "bottom_right":
            point = fitz.Point(rect.width - 120, rect.height - 30)
        elif position == "top_right":
            point = fitz.Point(rect.width - 120, 40)
        else: # bottom_center
            point = fitz.Point(rect.width / 2 - 30, rect.height - 30)

        page.insert_text(
            point,
            text,
            fontsize=11,
            color=(0.3, 0.3, 0.3)
        )

    doc.save(pdf_output)
    doc.close()

    if os.path.exists(pdf_output) and os.path.getsize(pdf_output) > 0:
        print("NUMBER_PDF_SUCCESS")
        sys.exit(0)
    else:
        print("Error: Output numbered PDF file was not created.")
        sys.exit(1)

except Exception as e:
    print(f"Exception: {str(e)}")
    sys.exit(1)
