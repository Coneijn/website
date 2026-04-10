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
        // Company Logo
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
        $this->SetTextColor(0, 51, 102);
        $this->Cell(0, 10, 'ASSIGNMENT OF CONTRACT', 0, 1, 'C');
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
$pdf->SetTitle('Assignment of Contract - '.$offer['property_title']);
$pdf->SetAuthor($companyName);
$pdf->SetCreator('FP Leads Real Estate System');

// Parties Information
$pdf->SectionTitle('PARTIES');
$pdf->SetFont('Arial','B',11);
$pdf->Cell(95, 7, 'ASSIGNOR (Original Buyer):', 0, 0);
$pdf->Cell(95, 7, 'ASSIGNEE (New Buyer):', 0, 1);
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
$pdf->Cell(0, 6, 'Original Contract Date: '.date('F j, Y', strtotime($offer['created_at'])), 0, 1);
$pdf->Ln(5);

// Assignment Terms
$pdf->SectionTitle('ASSIGNMENT TERMS');
$pdf->Clause('1', 'Assignment', 'Assignor hereby assigns, transfers, and conveys to Assignee all of Assignor\'s right, title, and interest in and to that certain Purchase Agreement dated '.date('F j, Y', strtotime($offer['created_at'])).' concerning the Property.');
$pdf->Clause('2', 'Consideration', 'Assignee agrees to pay Assignor the sum of $'.number_format($offer['amount'], 2).' as consideration for this Assignment, payable as follows: $'.number_format($offer['amount'] * 0.1, 2).' upon execution of this Agreement and the balance at closing.');
$pdf->Clause('3', 'Assignee Obligations', 'Assignee agrees to assume all of Assignor\'s obligations under the original Purchase Agreement and to perform all terms and conditions required thereunder.');
$pdf->Clause('4', 'Representations', 'Assignor represents that: (a) the original Purchase Agreement is in full force and effect; (b) no defaults exist under the original Purchase Agreement; and (c) Assignor has full authority to make this Assignment.');
$pdf->Clause('5', 'Release of Assignor', 'Upon successful closing with Assignee, Seller shall release Assignor from all obligations under the original Purchase Agreement.');

// Additional Sections
$pdf->AddPage();
$pdf->SectionTitle('GENERAL PROVISIONS');
$pdf->Clause('6', 'Entire Agreement', 'This Assignment contains the entire agreement between the parties and supersedes all prior negotiations, understandings, and agreements.');
$pdf->Clause('7', 'Governing Law', 'This Assignment shall be governed by and construed in accordance with the laws of the State of '.$offer['property_state'].'.');
$pdf->Clause('8', 'Binding Effect', 'This Assignment shall be binding upon and inure to the benefit of the parties hereto and their respective successors and assigns.');
$pdf->Clause('9', 'Counterparts', 'This Assignment may be executed in counterparts, each of which shall be deemed an original, but all of which together shall constitute one and the same instrument.');

// Signatures Page
$pdf->AddPage();
$pdf->SectionTitle('SIGNATURES');
$pdf->MultiCell(0, 6, 'IN WITNESS WHEREOF, the parties have executed this Assignment as of the date first written above.');
$pdf->Ln(15);

// Assignor Signature
$pdf->Cell(95, 6, 'ASSIGNOR:', 0, 0);
$pdf->Cell(95, 6, 'DATE:', 0, 1);
$pdf->Cell(95, 20, '', 'B', 0); // Signature line
$pdf->Cell(95, 20, '', 'B', 1); // Date line
$pdf->Cell(95, 6, $_SESSION['user']->name, 0, 0);
$pdf->Ln(10);

// Assignee Signature
$pdf->Cell(95, 6, 'ASSIGNEE:', 0, 0);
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
$pdf->Output('D', 'Assignment_of_Contract_'.$offerId.'.pdf');
exit();