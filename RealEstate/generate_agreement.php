<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/models/Offer.php';
require_once __DIR__ . '/models/Property.php';
require_once __DIR__ . '/models/User.php';

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

if (empty($_GET['offer_id'])) {
    die("Invalid request");
}

$offerId = (int)$_GET['offer_id'];
$offer = Offer::getById($offerId);

// Verify authorization
if (!$offer || $offer['property_owner_id'] != $_SESSION['user']->id) {
    die("Unauthorized access");
}

if ($offer['status'] !== 'accepted') {
    die("This offer hasn't been accepted yet");
}

// Include FPDF
require_once __DIR__ . '/lib/fpdf/fpdf.php';

class PDF extends FPDF {
    private $companyName = "FP Leads Real Estate";
    private $companyAddress = "333 W Trade St STE, Charlotte, NC, 28202";
    private $companyPhone = "919-504-5614";
    private $companyEmail = "info@mg.flipeandopapeles.com";
    
    function Header() {
        // Company Logo - replace with your actual logo path
        if (file_exists(__DIR__ . '/../assets/images/logo.png')) {
            $this->Image(__DIR__ . '/../assets/images/logo.png', 10, 10, 40);
        }
        
        // Company Info
        $this->SetFont('Arial','B',12);
        $this->Cell(0, 6, $this->companyName, 0, 1, 'R');
        $this->SetFont('Arial','',10);
        $this->Cell(0, 5, $this->companyAddress, 0, 1, 'R');
        $this->Cell(0, 5, 'Phone: '.$this->companyPhone, 0, 1, 'R');
        $this->Cell(0, 5, 'Email: '.$this->companyEmail, 0, 1, 'R');
        $this->Ln(10);
        
        // Document Title
        $this->SetFont('Arial','B',16);
        $this->SetTextColor(0, 51, 102); // Dark blue color
        $this->Cell(0, 10, 'PURCHASE AND SALE AGREEMENT', 0, 1, 'C');
        $this->SetTextColor(0);
        
        // Horizontal line
        $this->SetDrawColor(0, 51, 102);
        $this->SetLineWidth(0.5);
        $this->Line(10, $this->GetY(), 200, $this->GetY());
        $this->Ln(15);
    }
    
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->SetTextColor(128);
        $this->Cell(0, 10, 'Page '.$this->PageNo().'/{nb}', 0, 0, 'C');
        $this->Cell(0, 10, 'Generated on '.date('m/d/Y H:i'), 0, 0, 'R');
    }
    
    function SectionTitle($title) {
        $this->SetFont('Arial','B',12);
        $this->SetFillColor(240, 240, 240);
        $this->Cell(0, 8, $title, 0, 1, 'L', true);
        $this->SetFont('Arial','',11);
        $this->Ln(2);
    }
    
    function Clause($number, $title, $text) {
        $this->SetFont('Arial','B',11);
        $this->Cell(0, 7, $number.'. '.$title, 0, 1);
        $this->SetFont('Arial','',11);
        $this->MultiCell(0, 6, $text);
        $this->Ln(4);
    }
}

// Create PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();

// Set document information
$pdf->SetTitle('Purchase Agreement - '.$offer['property_title']);
$pdf->SetAuthor($companyName);
$pdf->SetCreator('FP Leads Real Estate System');

// Parties Information
$pdf->SectionTitle('PARTIES');
$pdf->SetFont('Arial','B',11);
$pdf->Cell(95, 7, 'SELLER:', 0, 0);
$pdf->Cell(95, 7, 'BUYER:', 0, 1);
$pdf->SetFont('Arial','',11);
$pdf->Cell(95, 6, $_SESSION['user']->name, 0, 0);
$pdf->Cell(95, 6, $offer['buyer_name'], 0, 1);
$pdf->Cell(95, 6, $_SESSION['user']->email, 0, 0);
$pdf->Cell(95, 6, $offer['buyer_email'], 0, 1);
$pdf->Cell(95, 6, $_SESSION['user']->phone, 0, 0);
$pdf->Cell(95, 6, $offer['buyer_phone'], 0, 1);
$pdf->Ln(10);

// Property Information
$pdf->SectionTitle('PROPERTY DESCRIPTION');
$pdf->Cell(0, 6, 'Address: '.$offer['property_address'], 0, 1);
$pdf->Cell(0, 6, 'Property ID: '.$offer['property_id'], 0, 1);
$pdf->Ln(5);

// Purchase Terms
$pdf->SectionTitle('PURCHASE TERMS');
$pdf->Clause('1', 'Purchase Price', 'The total purchase price for the Property shall be $'.number_format($offer['amount'], 2).' (the "Purchase Price").');
$pdf->Clause('2', 'Earnest Money Deposit', 'Buyer shall deposit $'.number_format($offer['amount'] * 0.01, 2).' (1% of Purchase Price) as earnest money within 3 business days of acceptance of this Agreement.');
$pdf->Clause('3', 'Closing Date', 'The closing of this transaction shall occur on or before '.date('F j, Y', strtotime('+30 days')).' (the "Closing Date").');
$pdf->Clause('4', 'Closing Costs', 'Closing costs shall be allocated as follows: Buyer responsible for lender fees and title insurance; Seller responsible for transfer taxes and deed preparation.');
$pdf->Clause('5', 'Property Condition', 'The Property is sold in its current "as-is" condition, except for any specific warranties contained herein.');

// Additional Sections
$pdf->AddPage();
$pdf->SectionTitle('REPRESENTATIONS AND WARRANTIES');
$pdf->Clause('6', 'Seller Representations', 'Seller represents and warrants that: (a) Seller has good and marketable title to the Property; (b) There are no liens or encumbrances on the Property except as disclosed; (c) Seller has full authority to enter into this Agreement.');
$pdf->Clause('7', 'Buyer Representations', 'Buyer represents and warrants that: (a) Buyer has conducted all desired inspections; (b) Buyer is financially able to complete the purchase; (c) Buyer has full authority to enter into this Agreement.');

$pdf->SectionTitle('DEFAULT AND REMEDIES');
$pdf->Clause('8', 'Buyer Default', 'If Buyer fails to perform under this Agreement, Seller may retain the earnest money as liquidated damages.');
$pdf->Clause('9', 'Seller Default', 'If Seller fails to perform under this Agreement, Buyer may seek specific performance or return of earnest money.');

// Signatures Page
$pdf->AddPage();
$pdf->SectionTitle('SIGNATURES');
$pdf->MultiCell(0, 6, 'IN WITNESS WHEREOF, the parties have executed this Agreement as of the date first written above.');
$pdf->Ln(15);

// Seller Signature
$pdf->Cell(95, 6, 'SELLER:', 0, 0);
$pdf->Cell(95, 6, 'DATE:', 0, 1);
$pdf->Cell(95, 20, '', 'B', 0); // Signature line
$pdf->Cell(95, 20, '', 'B', 1); // Date line
$pdf->Cell(95, 6, $_SESSION['user']->name, 0, 0);
$pdf->Ln(10);

// Buyer Signature
$pdf->Cell(95, 6, 'BUYER:', 0, 0);
$pdf->Cell(95, 6, 'DATE:', 0, 1);
$pdf->Cell(95, 20, '', 'B', 0); // Signature line
$pdf->Cell(95, 20, '', 'B', 1); // Date line
$pdf->Cell(95, 6, $offer['buyer_name'], 0, 0);
$pdf->Ln(15);

// Notary Section
$pdf->SectionTitle('NOTARY ACKNOWLEDGMENT');
$pdf->MultiCell(0, 6, 'On this ____ day of __________, 20__, before me, the undersigned notary public, personally appeared ________________________, proved to me through satisfactory evidence of identification to be the person whose name is signed above, and acknowledged to me that (he/she) signed it voluntarily for its stated purpose.');
$pdf->Ln(10);
$pdf->Cell(0, 6, 'Notary Public: _________________________', 0, 1);
$pdf->Cell(0, 6, 'My commission expires: _______________', 0, 1);

// Output the PDF
$pdf->Output('D', 'Purchase_Agreement_'.$offerId.'.pdf');
exit();