<?php
require_once('admin/db_connect.php');
$db = new Database(); 

if(session_status() == PHP_SESSION_NONE) {
    include('session.php');
}

// Array created to handle the error messages
$errors = array();

// Array to hold the JSON encoded data
$output = array('error' => false);

// Variables to hold the form data
$name = $tel = $district = $region = $loc = $crime = $occ = $addrs = $age = $gender = $evidence_id = $description = '';

$trans_id = $_POST['uid'];
$_SESSION['trans_id'] = $trans_id;

// Validate and assign form data
if(empty($_POST['name'])){
    array_push($errors, "The name cannot be empty, ensure it is entered");
} else { 
    $name = $_POST['name'];
}

if(empty($_POST['gender'])){
    array_push($errors, "The gender field cannot be empty, ensure it is entered");
} else { 
    $gender = $_POST['gender'];
}

if(empty($_POST['tel'])){
    array_push($errors,"The tel cannot be empty, ensure it is entered");
} else { 
    $tel = $_POST['tel'];
}

if(empty($_POST['occ'])){
    array_push($errors,"The occupation field cannot be empty, ensure it is entered");
} else { 
    $occ = $_POST['occ'];
}

if(empty($_POST['region'])){
    array_push($errors,"The region field cannot be empty, ensure it is entered");
} else { 
    $region = $_POST['region'];
}

if(empty($_POST['district'])){
    array_push($errors,"The district field cannot be empty, ensure it is entered");
} else { 
    $district = $_POST['district'];
}

if(empty($_POST['loc'])){
    array_push($errors,"The location field cannot be empty, ensure it is entered");
} else { 
    $loc = $_POST['loc'];
}

if(empty($_POST['crime_type'])){
    array_push($errors,"The crime type field cannot be empty, ensure it is entered");
} else { 
    $crime = $_POST['crime_type'];
}

if(empty($_POST['addrs'])){
    array_push($errors,"The address field cannot be empty, ensure it is entered");
} else { 
    $addrs = $_POST['addrs'];
}

if(empty($_POST['age'])){
    array_push($errors,"The age field cannot be empty, ensure it is entered");
} else { 
    $age = $_POST['age'];
}

// New fields for evidence
if(empty($_POST['evidence_id'])){
    array_push($errors,"The Evidence ID field cannot be empty, ensure it is entered");
} else { 
    $evidence_id = $_POST['evidence_id'];
}

if(empty($_POST['description'])){
    array_push($errors,"The description field cannot be empty, ensure it is entered");
} else { 
    $description = $_POST['description'];
}

// Handle errors or process the data
if($errors){
    $output = array('error' => true, $errors);
} else {  
    // Insert into complainant table
    $sql = "INSERT INTO complainant (case_id, comp_name, tel, region, district, loc, addrs, age, occupation, gender)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?);";

    $success = $db->insertRow($sql, [$trans_id, $name, $tel, $region, $district, $loc, $addrs, $age, $occ, $gender]);

    if($success) {
        // Insert into evidence table
        $sql_evidence = "INSERT INTO evidence (evidence_id, description, crime_type, case_id, date_added) 
                         VALUES (?, ?, ?, ?, NOW());";

        $evidence_success = $db->insertRow($sql_evidence, [$evidence_id, $description, $crime, $trans_id]);

        if ($evidence_success) {
            $output['url'] = "addcase.php?id=staff&caseid=$trans_id&crimetype=$crime";
        } else {
            $output['error'] = true;
            array_push($errors, "Failed to save evidence data.");
            $output = array('error' => true, $errors);
        }
    } else {
        $output['error'] = true;
        array_push($errors, "Failed to save complainant data.");
        $output = array('error' => true, $errors);
    }
}

echo json_encode($output);

$db->Disconnect();
?>
