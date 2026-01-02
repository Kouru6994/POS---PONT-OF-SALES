<?php
require('fpdf/fpdf.php');
require 'functions.php';

class PDF extends FPDF {
    function Header() {
        // Set margins
        $this->SetMargins(15, 15, 15);
        
        // Logo with better positioning
        $this->Image('logo.png', 15, 10, 25);
        
        // Company name with larger, bold font
        $this->SetFont('Arial', 'B', 20);
        $this->SetTextColor(44, 62, 80); // Dark blue color
        $this->Cell(0, 10, '', 0, 1, 'C'); // Spacing
        $this->Cell(0, 10, 'BOSS COFFEE', 0, 1, 'C');
        
        // Report title
        $this->SetFont('Arial', 'B', 16);
        $this->SetTextColor(52, 73, 94); // Slightly lighter blue
        $this->Cell(0, 8, 'Laporan Penjualan', 0, 1, 'C');
        
        // Address with improved styling
        $this->SetFont('Arial', '', 11);
        $this->SetTextColor(127, 140, 141); // Grey color
        $this->Cell(0, 6, 'Jl. Telekomunikasi, Jl. Terusan Buah Batu, Sukapura,', 0, 1, 'C');
        $this->Cell(0, 6, 'Kec. Dayeuhkolot, Kabupaten Bandung, Jawa Barat 40257', 0, 1, 'C');
        
        // Decorative line with gradient effect
        $this->Ln(5);
        $this->SetLineWidth(0.5);
        $this->SetDrawColor(41, 128, 185); // Blue line
        $this->Line(15, $this->GetY(), 195, $this->GetY());
        $this->SetLineWidth(0.2);
        $this->SetDrawColor(52, 152, 219); // Lighter blue line
        $this->Line(15, $this->GetY()+1, 195, $this->GetY()+1);
        
        $this->Ln(10);
    }

    function Footer() {
        $this->SetY(-25);
        
        // Footer line
        $this->SetDrawColor(189, 195, 199);
        $this->SetLineWidth(0.2);
        $this->Line(15, $this->GetY(), 195, $this->GetY());
        
        // Footer text
        $this->SetY(-20);
        $this->SetFont('Arial', '', 8);
        $this->SetTextColor(127, 140, 141);
        
        // Left side - Date
        $this->Cell(97, 5, 'Dicetak pada: ' . date('d M Y, H:i'), 0, 0, 'L');
        
        // Right side - Page number
        $this->Cell(97, 5, 'Halaman ' . $this->PageNo() . ' dari {nb}', 0, 0, 'R');
    }

    // Custom function for table header
    function TableHeader() {
        // Modern table header styling
        $this->SetFillColor(52, 152, 219); // Bright blue background
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 10);
        $this->SetLineWidth(0.2);
        
        // Column widths
        $this->Cell(15, 10, 'No', 1, 0, 'C', true);
        $this->Cell(30, 10, 'Tanggal', 1, 0, 'C', true);
        $this->Cell(50, 10, 'Nama', 1, 0, 'C', true);
        $this->Cell(20, 10, 'Jumlah', 1, 0, 'C', true);
        $this->Cell(35, 10, 'Harga', 1, 0, 'C', true);
        $this->Cell(35, 10, 'Total', 1, 1, 'C', true);
    }
}

// Database connection
$conn = mysqli_connect("localhost", "root", "", "bosscoffee");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Fetch data
$sql = 'SELECT * FROM penjualan ORDER BY tanggal DESC';
$data = mysqli_query($conn, $sql);

if (!$data || mysqli_num_rows($data) == 0) {
    die("Tidak ada data yang ditemukan.");
}

// Calculate total
$total_penjualan = 0;
$data_array = array();
while ($row = mysqli_fetch_assoc($data)) {
    $total_penjualan += $row['total'];
    $data_array[] = $row;
}

// Initialize PDF
$pdf = new PDF();
$pdf->AliasNbPages(); // For total page numbers
$pdf->AddPage();
$pdf->SetAutoPageBreak(true, 40);

// Add period information
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetTextColor(44, 62, 80);
$pdf->Cell(0, 8, 'Periode: ' . date('d M Y'), 0, 1, 'R');
$pdf->Ln(5);

// Add table
$pdf->TableHeader();

// Table content
$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(44, 62, 80);
$no = 1;

// Alternate row colors
$fillColor = false;
foreach ($data_array as $row) {
    // Set alternate row background
    if ($fillColor) {
        $pdf->SetFillColor(241, 245, 249);
    } else {
        $pdf->SetFillColor(255, 255, 255);
    }
    
    $pdf->Cell(15, 10, $no++, 1, 0, 'C', $fillColor);
    $pdf->Cell(30, 10, date('d/m/Y', strtotime($row['tanggal'])), 1, 0, 'C', $fillColor);
    $pdf->Cell(50, 10, $row['nama'], 1, 0, 'L', $fillColor);
    $pdf->Cell(20, 10, $row['jumlah'], 1, 0, 'C', $fillColor);
    $pdf->Cell(35, 10, 'Rp ' . number_format($row['harga'], 0, ',', '.'), 1, 0, 'R', $fillColor);
    $pdf->Cell(35, 10, 'Rp ' . number_format($row['total'], 0, ',', '.'), 1, 1, 'R', $fillColor);
    
    $fillColor = !$fillColor; // Toggle fill color
}

// Add total section
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetTextColor(44, 62, 80);
$pdf->Cell(150, 10, 'Total Penjualan:', 0, 0, 'R');
$pdf->SetTextColor(41, 128, 185);
$pdf->Cell(35, 10, 'Rp ' . number_format($total_penjualan, 0, ',', '.'), 0, 1, 'R');

// Add signature section
$pdf->Ln(20);
$pdf->SetFont('Arial', '', 11);
$pdf->SetTextColor(44, 62, 80);

// City and date
$pdf->Cell(0, 10, 'Bandung, ' . date('d M Y'), 0, 1, 'R');
$pdf->Ln(2);

// Signature
$pdf->Cell(140, 10, '', 0, 0);
$pdf->Cell(45, 10, 'Mengetahui,', 0, 1, 'C');
$pdf->Ln(15);

// Signature line and name
$pdf->SetDrawColor(189, 195, 199);
$pdf->Cell(140, 0, '', 0, 0);
$pdf->Cell(45, 0, '', 'B', 1, 'C');
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(140, 10, '', 0, 0);
$pdf->Cell(45, 10, 'Manager Penjualan', 0, 1, 'C');

// Output PDF
$pdf->Output('I', 'Laporan_Penjualan.pdf');
?>