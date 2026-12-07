import sys
import os

if len(sys.argv) < 4:
    print("Usage: python watermark_pdf.py <pdf_input> <pdf_output> <watermark_text> [opacity_level] [angle]")
    sys.exit(1)

pdf_input = sys.argv[1]
pdf_output = sys.argv[2]
watermark_text = sys.argv[3]
opacity_level = sys.argv[4] if len(sys.argv) > 4 else "medium"
angle_deg = int(sys.argv[5]) if len(sys.argv) > 5 else 45

if not os.path.exists(pdf_input):
    print(f"Error: Input PDF file does not exist: {pdf_input}")
    sys.exit(1)

try:
    import fitz  # PyMuPDF

    doc = fitz.open(pdf_input)
    
    # Determine color opacity (light grey tones)
    # Light = 0.85, Medium = 0.70, Dark = 0.40
    color_val = 0.70
    if opacity_level == "light":
        color_val = 0.85
    elif opacity_level == "dark":
        color_val = 0.40

    for page in doc:
        rect = page.rect
        # Calculate center point
        center_x = rect.width / 4
        center_y = rect.height / 2
        
        # Insert rotated text watermark
        page.insert_text(
            fitz.Point(center_x, center_y),
            watermark_text,
            fontsize=42,
            color=(color_val, color_val, color_val),
            morph=(fitz.Point(center_x, center_y), fitz.Matrix(angle_deg))
        )

    doc.save(pdf_output)
    doc.close()

    if os.path.exists(pdf_output) and os.path.getsize(pdf_output) > 0:
        print("WATERMARK_PDF_SUCCESS")
        sys.exit(0)
    else:
        print("Error: Output watermarked PDF file was not created.")
        sys.exit(1)

except Exception as e:
    print(f"Exception: {str(e)}")
    sys.exit(1)
