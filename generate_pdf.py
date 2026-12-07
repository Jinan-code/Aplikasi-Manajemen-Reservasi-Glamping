#!/usr/bin/env python3
"""
Generate PDF documentation from Markdown files.
Requires: pip install fpdf2 markdown
"""

import markdown
import re
from fpdf import FPDF

class MarkdownPDF(FPDF):
    def __init__(self):
        super().__init__()
        self.set_auto_page_break(auto=True, margin=20)
        # Use built-in helvetica (supports latin-1)
        # For unicode, we'd need external TTF, but helvetica works for basic chars
        
    def header(self):
        if self.page_no() > 1:
            self.set_font('helvetica', 'I', 8)
            self.set_text_color(100, 100, 100)
            self.cell(0, 5, 'Glamping Paradise - Dokumentasi Project', 0, 0, 'L')
            self.cell(0, 5, f'Page {self.page_no()}', 0, 1, 'R')
            self.line(10, 12, 200, 12)
            self.ln(5)

    def footer(self):
        self.set_y(-15)
        self.set_font('helvetica', 'I', 8)
        self.set_text_color(128, 128, 128)
        self.cell(0, 10, 'Aplikasi Manajemen Reservasi Glamping | UAS Pemrograman Web 2026', 0, 0, 'C')

    def add_title_page(self):
        self.add_page()
        self.ln(40)
        self.set_font('helvetica', 'B', 28)
        self.set_text_color(30, 60, 110)
        self.cell(0, 15, 'Glamping Paradise', 0, 1, 'C')
        self.ln(5)
        self.set_font('helvetica', '', 16)
        self.set_text_color(80, 80, 80)
        self.cell(0, 10, 'Aplikasi Manajemen Reservasi Glamping', 0, 1, 'C')
        self.ln(10)
        self.set_draw_color(30, 60, 110)
        self.set_line_width(0.5)
        self.line(60, self.get_y(), 150, self.get_y())
        self.ln(15)
        
        self.set_font('helvetica', '', 12)
        self.set_text_color(60, 60, 60)
        info = [
            ('URL Web (Local)', 'http://localhost/pemweb/UAS/frontend/index.html'),
            ('Repository', 'Branch: main'),
            ('Tech Stack', 'PHP 7.4+ | MySQL/SQLite | Vanilla JS'),
            ('Server', 'XAMPP (Apache + MySQL)'),
            ('', ''),
            ('Dibuat untuk', 'UAS Pemrograman Web 2026'),
            ('Developer', 'Single Developer'),
        ]
        for label, value in info:
            if label:
                self.set_font('helvetica', 'B', 11)
                self.cell(50, 8, label + ':', 0, 0)
                self.set_font('helvetica', '', 11)
                self.cell(0, 8, value, 0, 1)
            else:
                self.ln(4)
        
        self.ln(20)
        self.set_font('helvetica', 'I', 10)
        self.set_text_color(100, 100, 100)
        self.cell(0, 6, 'Dokumentasi ini di-generate otomatis dari file Markdown project', 0, 1, 'C')

    def parse_markdown(self, md_text):
        """Convert markdown to simple structured elements for PDF"""
        lines = md_text.split('\n')
        elements = []
        in_code_block = False
        code_lines = []
        in_table = False
        table_rows = []
        
        for line in lines:
            # Code block
            if line.strip().startswith('```'):
                if not in_code_block:
                    in_code_block = True
                    code_lines = []
                else:
                    in_code_block = False
                    elements.append(('code', '\n'.join(code_lines)))
                continue
            
            if in_code_block:
                code_lines.append(line)
                continue
            
            # Table
            if '|' in line and line.strip().startswith('|'):
                if not in_table:
                    in_table = True
                table_rows.append(line)
                continue
            elif in_table:
                in_table = False
                elements.append(('table', table_rows))
                table_rows = []
            
            # Headers
            if line.startswith('# '):
                elements.append(('h1', line[2:].strip()))
            elif line.startswith('## '):
                elements.append(('h2', line[3:].strip()))
            elif line.startswith('### '):
                elements.append(('h3', line[4:].strip()))
            elif line.startswith('#### '):
                elements.append(('h4', line[5:].strip()))
            
            # List items
            elif re.match(r'^[\s]*[-*+]\s+', line):
                indent = len(line) - len(line.lstrip())
                text = re.sub(r'^[\s]*[-*+]\s+', '', line)
                elements.append(('li', (indent // 2, text)))
            
            # Numbered list
            elif re.match(r'^[\s]*\d+\.\s+', line):
                indent = len(line) - len(line.lstrip())
                text = re.sub(r'^[\s]*\d+\.\s+', '', line)
                elements.append(('ol', (indent // 2, text)))
            
            # Horizontal rule
            elif line.strip() == '---' or line.strip() == '***':
                elements.append(('hr', None))
            
            # Empty line
            elif not line.strip():
                elements.append(('br', None))
            
            # Paragraph
            else:
                # Inline formatting
                text = self.process_inline(line)
                elements.append(('p', text))
        
        if in_table and table_rows:
            elements.append(('table', table_rows))
        
        return elements

    def sanitize(self, text):
        """Replace Unicode chars with ASCII equivalents for core fonts"""
        replacements = {
            '\u2014': '--',   # em dash
            '\u2013': '-',    # en dash
            '\u2018': "'",    # left single quote
            '\u2019': "'",    # right single quote
            '\u201c': '"',    # left double quote
            '\u201d': '"',    # right double quote
            '\u2022': '*',    # bullet
            '\u2026': '...',  # ellipsis
            '\u2713': 'v',    # checkmark
            '\u2714': 'v',    # heavy checkmark
            '\u274c': 'x',    # cross mark
            '\u2192': '->',   # right arrow
            '\u2190': '<-',   # left arrow
            '\u00a0': ' ',    # non-breaking space
            '\u00e9': 'e',    # e-acute
            '\u00e8': 'e',    # e-grave
            '\u00ea': 'e',    # e-circumflex
            '\u00eb': 'e',    # e-umlaut
            '\u00e7': 'c',    # c-cedilla
            '\u00f1': 'n',    # n-tilde
            '\u00fc': 'u',    # u-umlaut
            '\u00f6': 'o',    # o-umlaut
            '\u00e4': 'a',    # a-umlaut
            '\u00df': 'ss',   # sharp s
        }
        for k, v in replacements.items():
            text = text.replace(k, v)
        # Remove any remaining non-latin1 chars
        return text.encode('latin-1', 'ignore').decode('latin-1')

    def process_inline(self, text):
        """Process inline markdown formatting"""
        text = self.sanitize(text)
        # Bold
        text = re.sub(r'\*\*(.+?)\*\*', r'<b>\1</b>', text)
        text = re.sub(r'__(.+?)__', r'<b>\1</b>', text)
        # Italic
        text = re.sub(r'\*(.+?)\*', r'<i>\1</i>', text)
        text = re.sub(r'_(.+?)_', r'<i>\1</i>', text)
        # Code
        text = re.sub(r'`(.+?)`', r'<font face="helvetica">\1</font>', text)
        # Links (just show text)
        text = re.sub(r'\[(.+?)\]\(.+?\)', r'\1', text)
        return text

    def render_elements(self, elements):
        for elem in elements:
            typ = elem[0]
            
            if typ == 'h1':
                self.ln(4)
                self.set_font('helvetica', 'B', 18)
                self.set_text_color(30, 60, 110)
                self.cell(0, 10, self.sanitize(elem[1]), 0, 1)
                self.set_draw_color(30, 60, 110)
                self.set_line_width(0.4)
                self.line(10, self.get_y(), 200, self.get_y())
                self.ln(4)
                
            elif typ == 'h2':
                self.ln(3)
                self.set_font('helvetica', 'B', 14)
                self.set_text_color(40, 80, 130)
                self.cell(0, 8, self.sanitize(elem[1]), 0, 1)
                self.ln(2)
                
            elif typ == 'h3':
                self.ln(2)
                self.set_font('helvetica', 'B', 12)
                self.set_text_color(60, 100, 150)
                self.cell(0, 7, self.sanitize(elem[1]), 0, 1)
                self.ln(1)
                
            elif typ == 'h4':
                self.ln(1)
                self.set_font('helvetica', 'BI', 11)
                self.set_text_color(80, 80, 80)
                self.cell(0, 6, self.sanitize(elem[1]), 0, 1)
                self.ln(1)
                
            elif typ == 'p':
                self.set_font('helvetica', '', 10)
                self.set_text_color(40, 40, 40)
                self.multi_cell(0, 5, self.sanitize(elem[1]), 0, 'J')
                self.ln(1)
                
            elif typ == 'li':
                indent, text = elem[1]
                self.set_font('helvetica', '', 10)
                self.set_text_color(40, 40, 40)
                x = self.get_x() + 5 + (indent * 5)
                self.set_x(x)
                self.cell(5, 5, '*', 0, 0)
                self.multi_cell(0, 5, self.sanitize(text), 0, 'J')
                self.ln(0.5)
                
            elif typ == 'ol':
                indent, text = elem[1]
                self.set_font('helvetica', '', 10)
                self.set_text_color(40, 40, 40)
                x = self.get_x() + 5 + (indent * 5)
                self.set_x(x)
                self.cell(8, 5, '>', 0, 0)
                self.multi_cell(0, 5, self.sanitize(text), 0, 'J')
                self.ln(0.5)
                
            elif typ == 'code':
                self.set_font('helvetica', '', 8.5)
                self.set_fill_color(240, 240, 240)
                self.set_text_color(30, 30, 30)
                lines = elem[1].split('\n')
                for cline in lines:
                    self.set_x(15)
                    self.cell(0, 4.5, self.sanitize(cline), 0, 1, 'L', fill=True)
                self.ln(2)
                
            elif typ == 'table':
                self.render_table(elem[1])
                
            elif typ == 'br':
                self.ln(2)
                
            elif typ == 'hr':
                self.ln(2)
                self.set_draw_color(180, 180, 180)
                self.line(10, self.get_y(), 200, self.get_y())
                self.ln(4)

    def render_table(self, rows):
        if not rows:
            return
        
        # Parse table
        data = []
        for row in rows:
            cells = [c.strip() for c in row.split('|')[1:-1]]
            data.append(cells)
        
        if not data:
            return
        
        # Calculate column widths
        col_count = len(data[0])
        page_width = 190
        col_width = page_width / col_count
        
        # Header
        self.set_font('helvetica', 'B', 8)
        self.set_fill_color(30, 60, 110)
        self.set_text_color(255, 255, 255)
        for i, cell in enumerate(data[0]):
            self.cell(col_width, 6, self.sanitize(cell), 1, 0, 'C', fill=True)
        self.ln()
        
        # Rows
        self.set_font('helvetica', '', 8)
        self.set_text_color(40, 40, 40)
        fill = False
        for row in data[1:]:
            if row[0].startswith('---'):
                continue
            if fill:
                self.set_fill_color(245, 245, 250)
            else:
                self.set_fill_color(255, 255, 255)
            for i, cell in enumerate(row):
                self.cell(col_width, 5, self.sanitize(cell[:40]), 1, 0, 'L', fill=True)
            self.ln()
            fill = not fill
        self.ln(3)


def main():
    pdf = MarkdownPDF()
    
    # Read markdown files
    with open('README.md', 'r', encoding='utf-8') as f:
        readme = f.read()
    
    with open('DOCUMENTATION.md', 'r', encoding='utf-8') as f:
        doc = f.read()
    
    with open('DEPLOYMENT.md', 'r', encoding='utf-8') as f:
        deploy = f.read()
    
    with open('TESTING_EFFECTS.md', 'r', encoding='utf-8') as f:
        testing = f.read()
    
    # Title page
    pdf.add_title_page()
    
    # Table of Contents
    pdf.add_page()
    pdf.set_font('helvetica', 'B', 16)
    pdf.set_text_color(30, 60, 110)
    pdf.cell(0, 10, 'Daftar Isi', 0, 1)
    pdf.ln(5)
    
    toc = [
        ('1', 'Informasi Project', 3),
        ('2', 'Tech Stack', 3),
        ('3', 'Akun Demo', 3),
        ('4', 'Jobdesk Anggota', 4),
        ('5', 'Fitur Utama', 4),
        ('6', 'Struktur Folder', 5),
        ('7', 'Database', 6),
        ('8', 'Cara Install & Menjalankan', 6),
        ('9', 'Endpoint API', 6),
        ('10', 'Deliverables Checklist', 7),
        ('', '', ''),
        ('A', 'README - Fitur Lengkap', 8),
        ('B', 'DEPLOYMENT Guide', 12),
        ('C', 'TESTING Effects', 14),
    ]
    
    pdf.set_font('helvetica', '', 11)
    pdf.set_text_color(40, 40, 40)
    for num, title, page in toc:
        if num:
            pdf.set_font('helvetica', 'B', 11)
            pdf.cell(10, 7, num, 0, 0)
            pdf.set_font('helvetica', '', 11)
            pdf.cell(150, 7, title, 0, 0)
            pdf.cell(0, 7, str(page), 0, 1, 'R')
        else:
            pdf.ln(3)
    
    # Process DOCUMENTATION.md
    pdf.add_page()
    elements = pdf.parse_markdown(doc)
    pdf.render_elements(elements)
    
    # Process README.md (as appendix)
    pdf.add_page()
    pdf.set_font('helvetica', 'B', 16)
    pdf.set_text_color(30, 60, 110)
    pdf.cell(0, 10, 'Lampiran A: README Project', 0, 1)
    pdf.ln(5)
    elements = pdf.parse_markdown(readme)
    pdf.render_elements(elements)
    
    # Process DEPLOYMENT.md
    pdf.add_page()
    pdf.set_font('helvetica', 'B', 16)
    pdf.set_text_color(30, 60, 110)
    pdf.cell(0, 10, 'Lampiran B: Panduan Deployment', 0, 1)
    pdf.ln(5)
    elements = pdf.parse_markdown(deploy)
    pdf.render_elements(elements)
    
    # Process TESTING_EFFECTS.md
    pdf.add_page()
    pdf.set_font('helvetica', 'B', 16)
    pdf.set_text_color(30, 60, 110)
    pdf.cell(0, 10, 'Lampiran C: Hasil Testing', 0, 1)
    pdf.ln(5)
    elements = pdf.parse_markdown(testing)
    pdf.render_elements(elements)
    
    # Save
    output_path = 'DOKUMENTASI_GLAMPING_PARADISE.pdf'
    pdf.output(output_path)
    print(f'PDF generated: {output_path}')
    print(f'Pages: {pdf.page_no()}')


if __name__ == '__main__':
    main()