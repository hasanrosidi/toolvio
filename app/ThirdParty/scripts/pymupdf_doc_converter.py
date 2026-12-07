import sys
import os

if len(sys.argv) < 3:
    print("Usage: python pymupdf_doc_converter.py <pdf_input> <docx_output>")
    sys.exit(1)

pdf_input = sys.argv[1]
docx_output = sys.argv[2]

# Try 1: pdf2docx
try:
    from pdf2docx import Converter
    cv = Converter(pdf_input)
    cv.convert(docx_output, start=0, end=None)
    cv.close()
    if os.path.exists(docx_output) and os.path.getsize(docx_output) > 0:
        print("CONVERSION_SUCCESS_PDF2DOCX")
        sys.exit(0)
except Exception as e:
    print(f"pdf2docx notice: {e}")

# Try 2: PyMuPDF + python-docx (preserves images, tables, layout, fonts)
try:
    import fitz  # PyMuPDF
    from docx import Document
    from docx.shared import Inches, Pt, RGBColor
    from docx.enum.text import WD_ALIGN_PARAGRAPH
    import io

    doc = fitz.open(pdf_input)
    docx = Document()

    # Set narrow margins
    sections = docx.sections
    for section in sections:
        section.top_margin = Inches(0.5)
        section.bottom_margin = Inches(0.5)
        section.left_margin = Inches(0.6)
        section.right_margin = Inches(0.6)

    for page_num in range(len(doc)):
        page = doc[page_num]
        
        # 1. Extract Images on Page
        image_list = page.get_images(full=True)
        for img_index, img in enumerate(image_list):
            xref = img[0]
            base_image = doc.extract_image(xref)
            image_bytes = base_image["image"]
            image_ext = base_image["ext"]
            image_stream = io.BytesIO(image_bytes)
            
            p = docx.add_paragraph()
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER
            run = p.add_run()
            run.add_picture(image_stream, width=Inches(2.5))

        # 2. Extract Text Blocks & Tables
        blocks = page.get_text("blocks")
        for b in blocks:
            text = b[4].strip()
            if not text:
                continue
            
            lines = text.split("\n")
            # Check if tabular (lines contain tabs or multiple spaces)
            is_table = any("\t" in line or "  " in line for line in lines)
            
            if is_table:
                table_rows = []
                for line in lines:
                    cols = [c.strip() for c in line.replace("\t", "  ").split("  ") if c.strip()]
                    if cols:
                        table_rows.append(cols)
                
                if table_rows:
                    max_cols = max(len(r) for r in table_rows)
                    if max_cols > 1:
                        table = docx.add_table(rows=len(table_rows), cols=max_cols)
                        table.style = 'Table Grid'
                        for r_idx, row_data in enumerate(table_rows):
                            for c_idx, cell_value in enumerate(row_data):
                                if c_idx < max_cols:
                                    table.cell(r_idx, c_idx).text = cell_value
                        docx.add_paragraph() # spacing
                        continue

            # Standard paragraph block
            p = docx.add_paragraph()
            for line in lines:
                run = p.add_run(line + " ")
                if "DETAIL" in line or "PEMERINTAH" in line or "Perusahaan" in line or "TOTAL" in line:
                    run.bold = True
                    run.font.size = Pt(12)
                else:
                    run.font.size = Pt(10.5)

        if page_num < len(doc) - 1:
            docx.add_page_break()

    docx.save(docx_output)
    if os.path.exists(docx_output):
        print("CONVERSION_SUCCESS_FITZ")
        sys.exit(0)

except Exception as e:
    print(f"PyMuPDF Exception: {e}")
    sys.exit(1)
