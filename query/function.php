<?php  

require_once __DIR__ . '/conf.php';

//CONNECT DATABASE
function connect() {
    global $servername, $username, $password, $dbname;

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}


//INCOMING GET DOCUMENT ID
function getlastID() {
    
$conn = connect();
$current_date = date('Y-m');

$sql = "SELECT inc_docno, inc_date FROM tbl_incoming ORDER BY inc_date DESC LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $last_date = substr($row['inc_date'], 0, 7);
    $last_docb = substr($row['inc_docno'], 8, 12);
} else {
    $last_docb = 0;
    $last_date = '';
}


if ($current_date != $last_date) {
    $new_doc_no = 1;
} else {

    $new_doc_no = $last_docb + 1;
}

$doc_no_with_date = $current_date . '-' . str_pad($new_doc_no, 4, '0', STR_PAD_LEFT);
return $doc_no_with_date;

$conn->close();
}


//RELEASE GET DOCUMENT ID
function getReleaselastID() {
    
    $conn = connect();
    $current_date = date('Y-m');
    
    $sql = "SELECT rel_docno, rel_reldate FROM tbl_release ORDER BY rel_reldate DESC LIMIT 1";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $last_date = substr($row['rel_reldate'], 0, 7);
        $last_docb = substr($row['rel_docno'], 8, 12);
    } else {
        $last_docb = 0;
        $last_date = '';
    }
    
    
    if ($current_date != $last_date) {
        $new_doc_no = 1;
    } else {
    
        $new_doc_no = $last_docb + 1;
    }
    
    $doc_no_with_date = $current_date . '-' . str_pad($new_doc_no, 4, '0', STR_PAD_LEFT);
    
    return $doc_no_with_date;
    
    $conn->close();
    }


//INTERNAL GET DOCUMENT ID
function getInternallastID() {
    
    $conn = connect();
    $current_date = date('Y');
    
    $sql = "SELECT int_docno, int_date FROM tbl_internal ORDER BY int_date DESC LIMIT 1";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $last_date = substr($row['int_date'], 0, 4);
        $last_docb = substr($row['int_docno'], 5, 9);
    } else {
        $last_docb = 0;
        $last_date = '';
    }
    
    
    if ($current_date != $last_date) {
        $new_doc_no = 1;
    } else {
    
        $new_doc_no = $last_docb + 1;
    }
    
    $doc_no_with_date = $current_date . '-' . str_pad($new_doc_no, 5, '0', STR_PAD_LEFT);
    
    return $doc_no_with_date;
    
    $conn->close();
    }

//OPTIONS DIVISION
function get_options($div_select) {

    global $servername, $username, $password, $dbname;

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = " SELECT * FROM tbl_account WHERE acct_division = '$div_select' ";
    $result = $conn->query($sql);

    $data = array();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }

    $conn->close();

    return $data;
}



//DROPDOWN DIVISION
function generate_dropdown($options) {

    foreach ($options as $option) {
        $dropdown .= "<option value='" . $option["acct_name"] . "'>" . $option["acct_name"] . "</option>";
    }

    return $dropdown;
}




//CHECK INCOMING DOC NO
function checkIncDocNo($IncDocNo) {
    $conn = connect();
    $checkDocNo = mysqli_real_escape_string($conn, $IncDocNo);

    $query = "SELECT COUNT(*) FROM tbl_incoming WHERE inc_docno = '$checkDocNo'";

    $result = mysqli_query($conn, $query);

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $rowCount = $row['COUNT(*)'];

        if ($rowCount > 0) {
            return true;
        }
    }

    return false;
}


//CHECK OUTGOING DOC NO
function checkRelDocNo($RelDocNo) {
    $conn = connect();
    $checkDocNo = mysqli_real_escape_string($conn, $RelDocNo);

    $query = "SELECT COUNT(*) FROM tbl_release WHERE rel_docno = '$checkDocNo'";

    $result = mysqli_query($conn, $query);

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $rowCount = $row['COUNT(*)'];

        if ($rowCount > 0) {
            return true;
        }
    }

    return false;
}



//CHECK INTERNAL DOC NO
function checkIntDocNo($IntDocNo) {
    $conn = connect();
    $checkDocNo = mysqli_real_escape_string($conn, $IntDocNo);

    $query = "SELECT COUNT(*) FROM tbl_internal WHERE int_docno = '$checkDocNo'";

    $result = mysqli_query($conn, $query);

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $rowCount = $row['COUNT(*)'];

        if ($rowCount > 0) {
            return true;
        }
    }

    return false;
}

//GET HEIGHT VALUE
function getEdit() {
    $conn = connect();
    $IDno = 1;

    $query = "SELECT set_edit FROM tbl_settings WHERE id = '$IDno'";

    $result = mysqli_query($conn, $query);

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $heightValue = $row['set_edit'];

        if ($heightValue !== null) {
            return $heightValue;
        }
    }

    return "Edit Value not found";
}



//GET UPLOAD VALUE
function getUpload() {
    $conn = connect();
    $IDno = 1;

    $query = "SELECT set_upload FROM tbl_settings WHERE id = '$IDno'";

    $result = mysqli_query($conn, $query);

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $heightValue = $row['set_upload'];

        if ($heightValue !== null) {
            return $heightValue;
        }
    }

    return "Upload Value not found";
}


//GET CANCEL VALUE
function getCancel() {
    $conn = connect();
    $IDno = 1;

    $query = "SELECT set_cancel FROM tbl_settings WHERE id = '$IDno'";

    $result = mysqli_query($conn, $query);

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $heightValue = $row['set_cancel'];

        if ($heightValue !== null) {
            return $heightValue;
        }
    }

    return "Cancel Value not found";
}
?>