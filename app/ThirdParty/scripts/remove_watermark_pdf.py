import sys
import argparse
import fitz  # PyMuPDF

def remove_watermark(input_pdf, output_pdf, watermark_text=""):
    try:
        doc = fitz.open(input_pdf)
        
        # Build search keywords in ASCII and HEX
        raw_keywords = ["CONFIDENTIAL", "Draft", "DRAFT", "SAMPLE", "Sample", "WATERMARK", "Watermark", "DO NOT COPY"]
        if watermark_text and watermark_text.strip():
            raw_keywords.insert(0, watermark_text.strip())

        kw_list = []
        for kw in raw_keywords:
            kw_ascii = kw.lower()
            kw_hex = kw.encode('utf-8').hex().lower()
            kw_list.append((kw_ascii, kw_hex))

        for page in doc:
            contents = page.get_contents()
            for xref in contents:
                stream_bytes = doc.xref_stream(xref)
                if not stream_bytes:
                    continue
                
                try:
                    stream_str = stream_bytes.decode('latin1', errors='ignore')
                    stream_lower = stream_str.lower()
                    
                    found_wm = False
                    for ascii_kw, hex_kw in kw_list:
                        if hex_kw in stream_lower or ascii_kw in stream_lower:
                            found_wm = True
                            break

                    if found_wm:
                        # Blank out the isolated watermark stream object without touching document text/tables
                        doc.update_stream(xref, b" ")
                except Exception:
                    pass

            page.clean_contents()

        doc.save(output_pdf)
        doc.close()
        print("SUCCESS")
        sys.exit(0)
    except Exception as e:
        print(f"ERROR: {str(e)}", file=sys.stderr)
        sys.exit(1)

def main():
    parser = argparse.ArgumentParser(description='PDF Watermark Remover via PyMuPDF Stream Isolation')
    parser.add_argument('--input', required=True, help='Path to input PDF file')
    parser.add_argument('--output', required=True, help='Path to save output PDF file')
    parser.add_argument('--text', default='', help='Watermark text string to search and remove')

    args = parser.parse_args()
    remove_watermark(args.input, args.output, args.text)

if __name__ == '__main__':
    main()
