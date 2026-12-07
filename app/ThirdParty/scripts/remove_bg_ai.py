import sys
import argparse
from rembg import remove
from PIL import Image

def main():
    parser = argparse.ArgumentParser(description='AI Background Remover CLI')
    parser.add_argument('--input', required=True, help='Path to input image file')
    parser.add_argument('--output', required=True, help='Path to save output transparent PNG')
    
    args = parser.parse_args()

    try:
        input_image = Image.open(args.input)
        output_image = remove(input_image)
        output_image.save(args.output, format='PNG')
        print("SUCCESS")
        sys.exit(0)
    except Exception as e:
        print(f"ERROR: {str(e)}", file=sys.stderr)
        sys.exit(1)

if __name__ == '__main__':
    main()
