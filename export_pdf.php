<?php
session_start();

if(!isset($_SESSION['admin_name'])){
   header('location:index.php');
}

require_once('library/tcpdf/tcpdf.php');
include_once('query/conf.php');


// $filter="2023-04-0203";
$tbl_name=$_GET['s_doc'];
$client=$_GET['p_cli'];
$subject=$_GET['p_sub'];
$divs=$_GET['p_div'];
$names=$_GET['p_name'];
$sort=$_GET['p_sort'];
// $order=$_GET['p_order'];
// $lim=$_GET['p_lim'];
$datefrom=$_GET['s_datefrom'];
$dateto=$_GET['s_dateto'];

class CustomTCPDF extends TCPDF {
    private $showHeader = true;

    // SHOW/HIDE HEADER
    public function setShowHeader($showHeader) {
        $this->showHeader = $showHeader;
    }

    // PAGE HEADER
    public function Header() {
        if (!$this->showHeader) {
            return;
        }

        //LOGO
        // Image($file, $x='', $y='', $w=0, $h=0, $type='', $link='', $align='', $resize=false, $dpi=300, $palign='', $ismask=false, $imgmask=false, $border=0, $fitbox=false, $hidden=false, $fitonpage=false)
        $this->Image('image/mgbxi_logo.jpg', 16, 3, 30, 30, 'JPG', 'https://region11.mgb.gov.ph/', '', true, 150, '', false, false, 0, false, false, false);
        $this->Image('image/mgbxi_iso.jpg', 150, 4, 40, 28, 'JPG', 'https://region11.mgb.gov.ph/', 'Rigt', true, 150, '', false, false, 0, false, false, false);

        $this->Ln(3);
        $this->SetFont('helvetica', 'B', 8);
        
        
        $this->SetX(53);
        $this->Cell(0, 0, 'Republic of the Philippines', 0, 1, '', 0, 'region11.mgb.gov.ph', 0, false, 'T', '0');
        $this->SetX(53);
        $this->Cell(0, 0, 'Department of Environment and Natural Reosurces', 0, 1, '', 0, 'region11.mgb.gov.ph', 0, false, 'T', 0);
        $this->SetX(53);

        $this->SetFont('helvetica', 'B', 11);
        $this->SetX(53);
        $this->Cell(0, 0, 'MINES AND GEOSCIENCES BUREAU', 0, 1, '', 0, 'region11.mgb.gov.ph', 0, false, 'T', 0);
        $this->SetX(53);
        $this->Cell(0, 5, 'Regional Office No. XI', 0, 1, '', 0, 'region11.mgb.gov.ph', 0, false, 'T', 0);

        $this->SetFont('helvetica', 'B', 8);
        $this->SetX(53);
        $this->Cell(0, 0, '2F EMB-MGB XI Bldg. 3rd Ave corner V. Guzman Street ', 0, 1, '', 0, 'region11.mgb.gov.ph', 0, false, 'T', 'M');
        $this->SetX(53);
        $this->Cell(0, 0, 'Brgy. 27-C, Davao City 8000', 0, 1, '', 0, 'region11.mgb.gov.ph', 0, false, 'T', 3);
        $this->SetX(53);
        $this->Cell(0, 0, 'Tel No. (082) 221-6535; (082) 224-1536 Email: Region11@mgb.gov.ph', 0, 1, '', 0, 'region11.mgb.gov.ph', 0, false, 'T', 3);
        
        //VERTICAL LINE
        $this->SetFillColor(255, 255, 0);
        $this->Line(10, 35, 200, 35, array('width' => 1, 'color' => array(255, 255, 0), 'cap' => 'butt'));
    }
    

    // PAGE FOOTER
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);

        //FOOTER CONTENT
        $this->Cell(0, 6, 'Page ' . $this->getAliasNumPage() . ' of ' . $this->getAliasNbPages(), 0, 1, 'C', 0, '', 0, false, 'T', 'M');
        $this->Cell(0, 0, '"MINING SHALL BE PRO-PEOPLE AND PRO-ENVIRONMENT IN"', 0, 1, 'C', 0, 'region11.mgb.gov.ph', 0, false, 'T', 'M');
        $this->Cell(0, 0, '"SUSTAINING WEALTH CREATION AND IMPROVED QUALITY OF LIFE"', 0, 1, 'C', 0, 'region11.mgb.gov.ph', 0, false, 'T', 'M');
        
        //VERTICAL LINE
        $this->SetFillColor(255, 255, 0);
        $this->Line(10, 282, 200, 282, array('width' => 0.3, 'color' => array(0, 0, 0), 'cap' => 'butt'));
    }
}

// CREATE PDF DOCUMENT
$pdf = new CustomTCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Developer: Ivar Naman');
$pdf->SetTitle('MGBXI-Document Action Tracking System');
// PDF CONTENT
$pdf->AddPage();

// SHOW HEADER 1ST PAGE
$pdf->setShowHeader(true);


$pdf->SetFont('helvetica', '', 15);
$pdf->SetY(40);
$pdf->Cell(0, 0, 'SYSTEM GENERATED REPORT', 0, 1, 'C', 0, '', 0, false, 'T', 0);

$tbl_b = "";

if($tbl_name == "tbl_incoming"){
    $tbl_b = "(Incoming Document)";

}elseif($tbl_name == "tbl_release"){
    $tbl_b = "(Outgoing Document)";

}elseif($tbl_name == "tbl_transact"){
    $tbl_b = "(History of Incoming Document)";

}elseif($tbl_name == "tbl_internal"){
    $tbl_b = "(Internal Document)";

}elseif($tbl_name == "tbl_history"){
    $tbl_b = "(History of Internal Document)";

}


$pdf->SetY(45);
$pdf->Cell(0, 0, $tbl_b , 0, 1, 'C', 0, '', 0, false, 'T', 0);


$pdf->SetFont('helvetica', 'I', 10);
$pdf->SetY(55);
$pdf->Cell(0, 0, '*This data is generated from database*', 0, 1, '', 0, '', 0, false, 'T', 0);

$pdf->SetFont('helvetica', '', 8);
$pdf->SetY(60);



if($tbl_name == "tbl_incoming"){
    $queryy = "SELECT * FROM $tbl_name WHERE inc_sender LIKE '%$client%' AND inc_subject LIKE '%$subject%' AND inc_transdiv LIKE '%$divs%' AND inc_toname LIKE '%$names%' AND DATE(inc_date) BETWEEN '$datefrom' AND '$dateto' ORDER BY inc_date $sort";

}elseif($tbl_name == "tbl_release"){
    $queryy = "SELECT * FROM $tbl_name WHERE rel_incclient LIKE '%$client%' AND rel_incsubject LIKE '%$subject%' AND rel_todiv LIKE '%$divs%' AND rel_toname LIKE '%$names%' AND DATE(rel_reldate) BETWEEN '$datefrom' AND '$dateto' ORDER BY rel_reldate $sort";

}elseif($tbl_name == "tbl_transact"){
    $queryy = "SELECT * FROM $tbl_name WHERE trans_sender LIKE '%$client%' AND trans_subject LIKE '%$subject%' AND trans_todiv LIKE '%$divs%' AND trans_toname LIKE '%$names%' AND DATE(trans_date) BETWEEN '$datefrom' AND '$dateto' ORDER BY trans_date $sort";

}elseif($tbl_name == "tbl_internal"){
    $queryy = "SELECT * FROM $tbl_name WHERE int_addressee LIKE '%$client%' AND int_subject LIKE '%$subject%' AND int_creatediv LIKE '%$divs%' AND int_createby LIKE '%$names%' AND DATE(int_date) BETWEEN '$datefrom' AND '$dateto' ORDER BY int_date $sort";

}elseif($tbl_name == "tbl_history"){
    $queryy = "SELECT * FROM $tbl_name WHERE hist_addressee LIKE '%$client%' AND hist_subject LIKE '%$subject%' AND hist_todiv LIKE '%$divs%' AND hist_toname LIKE '%$names%' AND DATE(hist_date) BETWEEN '$datefrom' AND '$dateto' ORDER BY hist_date $sort";
}


$result = mysqli_query($conn, $queryy);

$table = '<table border="1">';
$table .= '<tr><th>#</th><th colspan="3">DOCUMENT NO. <br>DATE AND TIME </th><th colspan="3"> CLIENT </th><th colspan="5">SUBJECT</th><th colspan="3">ENDORSED TO</th><th colspan="2">STATUS</th></tr>';
$NumData = 1;
while ($row = mysqli_fetch_array($result)) {
   
    if($tbl_name == "tbl_incoming"){
        $table .= '<tr><td> '.$NumData.'</td><td colspan="3"> ' . $row['inc_docno'] .' <br> '. $row['inc_date'] .'</td><td colspan="3"> '.$row['inc_sender']. '</td><td colspan="5"> ' . $row['inc_subject'] . '</td><td colspan="3">' . $row['inc_transdiv'] . ' ' . $row['inc_toname'] . '</td><td colspan="2"> ' . $row['inc_status'] . '</td></tr>';
    
    }elseif($tbl_name == "tbl_release"){
        $table .= '<tr><td> '.$NumData.'</td><td colspan="3"> ' . $row['rel_docno'] .' <br> '. $row['rel_reldate'] .'</td><td colspan="3"> '.$row['rel_incclient']. '</td><td colspan="5"> ' . $row['rel_incsubject'] . '</td><td colspan="3">' . $row['rel_todiv'] . ' ' . $row['rel_toname'] . '</td><td colspan="2"> ' . $row['rel_status'] . '</td></tr>';
    
    }elseif($tbl_name == "tbl_transact"){
        $table .= '<tr><td> '.$NumData.'</td><td colspan="3"> ' . $row['trans_docno'] .' <br> '. $row['trans_date'] .'</td><td colspan="3"> '.$row['trans_sender']. '</td><td colspan="5"> ' . $row['trans_subject'] . '</td><td colspan="3">' . $row['trans_todiv'] . ' ' . $row['trans_toname'] . '</td><td colspan="2"> ' . $row['trans_status'] . '</td></tr>';
    
    }elseif($tbl_name == "tbl_internal"){
        $table .= '<tr><td> '.$NumData.'</td><td colspan="3"> ' . $row['int_docno'] .' <br> '. $row['int_date'] .'</td><td colspan="3"> '.$row['int_addressee']. '</td><td colspan="5"> ' . $row['int_subject'] . '</td><td colspan="3">' . $row['int_transdiv'] . ' ' . $row['int_toname'] . '</td><td colspan="2"> ' . $row['int_status'] . '</td></tr>';
    
    }elseif($tbl_name == "tbl_history"){
        $table .= '<tr><td> '.$NumData.'</td><td colspan="3"> ' . $row['hist_docno'] .' <br> '. $row['hist_date'] .'</td><td colspan="3"> '.$row['hist_addressee']. '</td><td colspan="5"> ' . $row['hist_subject'] . '</td><td colspan="3">' . $row['hist_todiv'] . ' ' . $row['hist_toname'] . '</td><td colspan="2"> ' . $row['hist_status'] . '</td></tr>';
    }
    
    
    $NumData++;
}
$table .= '</table>';


//HIDE HEADER 2ND PAGE
$pdf->setShowHeader(false);

$pdf->writeHTML($table, true, false, true, false, '');



// PDF OUTPUT
$pdf->Output('Report.pdf', 'I');
