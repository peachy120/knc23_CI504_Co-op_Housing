<?php
//put the css here too
echo     "<html><head><link href='CSS/style.css' rel='stylesheet'></head><body>";

//find out which query has been selected
if (isset($_POST['submit'])) {
    
    //show the html page again
    
    
    if($_POST['qry']=='qry1'){
        runSQL("SELECT tTenancy.tenancyID, tAccommodation.accomID, tAccommodation.building, tAccommodation.floor, tAccommodation.flatNo, tAccommodation.roomNo, tAccommodation.accomType, tAccommodation.rentPCM, tTenancy.startDate, tTenancy.endDate, tMember.memberID, tMember.memberFName, tMember.memberSName, tMember.memberEmail, CURRENT_DATE() AS TodayDate, tAccommodation.rentPCM AS MonthlyRentDue FROM tTenancy
INNER JOIN tMember ON tTenancy.memberID = tMember.memberID
INNER JOIN tAccommodation ON tTenancy.accomID = tAccommodation.accomID;");

    } else if ($_POST['qry']=='qry2.1') {
        runSQL("SELECT * FROM tMember;");
    
    } else if ($_POST['qry']=='qry2.2') {
        runSQL("SELECT * FROM tAccommodation;");

    } else if ($_POST['qry']=='qry2.3') {
        runSQL("SELECT * FROM tTenancy;");

    } else if ($_POST['qry']=='qry2.4') {
        runSQL("SELECT * FROM tPayment;");

    } else if ($_POST['qry']=='qry2.5') {
        runSQL("SELECT * FROM tWorkRecord;");

    } else if ($_POST['qry']=='qry3'){
        runSQL("SELECT * FROM tMember 
WHERE memberType = 'APPLICANT' || memberType = 'LEFT';");

    } else if ($_POST['qry']=='qry4'){
        runSQL("SELECT tMember.memberID, tMember.memberFName, tMember.memberSName, tMember.memberType, tTenancy.tenancyID, tAccommodation.accomID, tTenancy.startDate, tTenancy.endDate, tAccommodation.building, tAccommodation.floor, tAccommodation.flatNo, tAccommodation.roomNo, tAccommodation.accomType, tAccommodation.rentPCM FROM tMember
INNER JOIN tTenancy ON tMember.memberID = tTenancy.memberID
INNER JOIN tAccommodation ON tTenancy.accomID = tAccommodation.accomID;");

    } else if ($_POST['qry']=='qry4.1'){
        runSQL("SELECT tAccommodation.accomID,tAccommodation.building, tAccommodation.floor, tAccommodation.flatNo, tAccommodation.roomNo, tAccommodation.accomType, tAccommodation.rentPCM, tTenancy.tenancyID, tTenancy.startDate, tTenancy.endDate FROM tAccommodation
INNER JOIN tTenancy ON tAccommodation.accomID = tTenancy.accomID
WHERE tAccommodation.accomID = 1018;");

    } else if ($_POST['qry']=='qry5'){
        runSQL("SELECT tTenancy.tenancyID, tTenancy.startDate, tTenancy.endDate, tAccommodation.accomID, tAccommodation.building, tAccommodation.floor, tAccommodation.flatNo, tAccommodation.roomNo, tAccommodation.accomType, tAccommodation.rentPCM, tMember.memberID, tMember.memberFName, tMember.memberSName, tMember.memberTel, tMember.memberEmail, tPayment.paymentID, tPayment.paymentDate, tPayment.paymentType, tPayment.paymentRefNo, tPayment.paymentAmount, tPayment.receiverBankName, tPayment.receiverAccNo, tPayment.transactionCode, tPayment.cardLast4Digits, tPayment.cardBrand, tPayment.cardType FROM tTenancy 
INNER JOIN tMember ON tTenancy.memberID = tMember.memberID 
INNER JOIN tAccommodation ON tTenancy.accomID = tAccommodation.accomID 
INNER JOIN tPayment ON tTenancy.tenancyID = tPayment.tenancyID 
ORDER BY tPayment.paymentDate DESC; ");

    } else if ($_POST['qry']=='qry6.1'){
        runSQL("SELECT tMember.memberID, tMember.memberFName, tMember.memberSName, tMember.memberTel, tMember.memberEmail, tMember.memberType,tWorkRecord.workRecordID, tWorkRecord.workDate, tWorkRecord.workCode, tWorkRecord.workHours FROM tWorkRecord
INNER JOIN tMember ON tWorkRecord.memberId = tMember.memberID
INNER JOIN tWork ON tWorkRecord.workCode = tWork.workCode;");

    } else if ($_POST['qry']=='qry6.2'){
        runSQL("SELECT memberID, SUM(workHours) FROM tWorkRecord
GROUP BY memberID;");

    } else if ($_POST['qry']=='qry6.3'){
        runSQL("SELECT * FROM totalWorkHoursPerMemberView;");

    } else if ($_POST['qry']=='qry6.4'){
        runSQL("SELECT * FROM totalWorkHoursPerWorkTypeView;");

    } else if ($_POST['qry']=='qry6.5'){
        runSQL("SELECT * FROM totalWorkHoursIn2025;");

    } else if ($_POST['qry']=='qry6.6'){
        runSQL("SELECT * FROM totalWorkHoursInDec2025;");

    } else if ($_POST['qry']=='qry6.7'){
        runSQL("SELECT * FROM totalWorkHoursPercentagePerApplicantView;");

    } else if ($_POST['qry']=='qry6.8'){
        runSQL("SELECT * FROM totalWorkHoursPercentagePerFullView;");

    } else if ($_POST['qry']=='qry7'){
        runSQL("SELECT tTenancy.tenancyID, tTenancy.startDate, tTenancy.endDate, tAccommodation.accomID, tAccommodation.accomType, tAccommodation.rentPCM, tMember.memberID, tMember.memberFName, tMember.memberSName, tMember.memberTel, tMember.memberEmail, tPayment.paymentID, tPayment.paymentDate, tPayment.paymentType, tPayment.paymentRefNo, tPayment.paymentAmount, tPayment.receiverBankName, tPayment.receiverAccNo, tPayment.transactionCode, tPayment.cardLast4Digits, tPayment.cardBrand, tPayment.cardType FROM tTenancy
INNER JOIN tAccommodation ON tTenancy.accomID = tAccommodation.accomID
INNER JOIN tMember ON tTenancy.memberID = tMember.memberID
INNER JOIN tPayment ON tTenancy.tenancyID = tPayment.tenancyID;");

    } else if ($_POST['qry']=='qry7.1'){
        runSQL("SELECT tTenancy.tenancyID, tTenancy.startDate, tTenancy.endDate, tMember.memberID, tMember.memberFName, tMember.memberSName, tMember.memberTel, tMember.memberEmail, tAccommodation.accomID, tAccommodation.building, tAccommodation.floor, tAccommodation.flatNo, tAccommodation.roomNo, tAccommodation.accomType, tAccommodation.rentPCM, SUM(tPayment.paymentAmount) AS totalRentPaid, (12 * tAccommodation.rentPCM) AS expectedRent, (SUM(tPayment.paymentAmount) - (12 * tAccommodation.rentPCM)) AS rentArrear FROM tTenancy
INNER JOIN tPayment ON tTenancy.tenancyID = tPayment.tenancyID
INNER JOIN tAccommodation ON tTenancy.accomID = tAccommodation.accomID
INNER JOIN tMember ON tTenancy.memberID = tMember.memberID
GROUP BY tTenancy.tenancyID;");

    } else if ($_POST['qry']=='qry8'){
        runSQL("Select memberFName, memberSName from tMember order by memberID");

    } else if ($_POST['qry']=='qry9'){
        runSQL("SELECT currentTenancy.accomID, SUM(GREATEST(DATEDIFF(currentTenancy.startDate, previousTenancy.endDate) - 1, 0)) AS noOfDaysAsEmpty FROM tTenancy previousTenancy
JOIN tTenancy currentTenancy ON previousTenancy.accomID = currentTenancy.accomID
AND previousTenancy.endDate = (
    SELECT MAX(previousTenancy.endDate) FROM tTenancy
    WHERE previousTenancy.accomID = currentTenancy.accomID
    AND previousTenancy.endDate < currentTenancy.startDate
    )
GROUP BY currentTenancy.accomID;");

    } else if ($_POST['qry']=='qry10'){
        runSQL("UPDATE tMember
SET tMember.memberType = 'FULL'
WHERE tMember.memberType = 'APPLICANT'
AND (
    SELECT SUM(tWorkRecord.workHours) FROM tWorkRecord
    WHERE tWorkRecord.memberID = tMember.memberID
    ) >= 30;");

    } else if ($_POST['qry']=='qry11'){
        runSQL("Select memberFName, memberSName from tMember order by memberID");

    } 
}

if (isset($_POST['submitMember'])) {
    submitMemberForm();
}

if (isset($_POST['submitWork'])) {
    submitWorkForm();
}

if (isset($_POST['submitTenancy'])) {
    submitTenancyForm();
}

if (isset($_POST['submitPayment'])) {
    submitPaymentForm();
}

if (isset($_POST['Reset'])) {

}

function improve_input($data){
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function runSQL($txt){
    
    //connection variables - you'll need to change these to match YOUR own database
    //also the queries will need to change, to match YOUR database
    //because this page is on this server
    $servername = "brighton";
    //need to have a specific user (add in User Mgr from MySQL in dashboard)
    $username = "knc23_CI504_Tester";
    //need to have a database of this name
    $password = "CI504_Tester";  //shouldn't really be in plain text
    $db="knc23_CI504_Assessment_Co-op_Housing";     

    $mysqli = new mysqli($servername, $username,$password,$db);
    
    // check connection 
    if ($mysqli->connect_errno) {
        printf("Connect failed why oh why: %s\n", $mysqli->connect_error);
        exit();
    }


  if ($result = $mysqli->query($txt)) {
        $noFields= $result->field_count;
        printf("Result set has %d field(s).\n", $result->field_count);
        echo "<br/>";
        printf("Result set has %d row(s).\n",$result->num_rows);
        echo "<br/>";
        
      
        /* Get field titles for all columns */
        $finfo = $result->fetch_fields();
       //start the table
       
      
       echo "<table>";
        echo "<tr>";
        foreach ($finfo as $val) {
            echo "<th>";
            printf("%s  \n",   $val->name);
            echo "</th>";

      
        }
        echo "<tr>"; 

            //now get each field from the row            
            while ($row = $result->fetch_array())  {
                //now get each fields out of that row
                //notice - noFields was set earlier
                for($i = 0; $i < $noFields; $i++){
                    echo "<td>";
                    echo $row[$i];
                    echo "</td>";
                }
                echo "</tr>"; 
            }    

         echo "</table>";
        // free result set
       $result->free();
    }

    //close connection
    $mysqli->close();
}

function submitMemberForm(){

    echo "<h3>submitMemberForm() called</h3>";
    
    //connection variables - you'll need to change these to match YOUR own database
    //also the queries will need to change, to match YOUR database
    //because this page is on this server
    $servername = "brighton";
    //need to have a specific user (add in User Mgr from MySQL in dashboard)
    $username = "knc23_CI504_Tester";
    //need to have a database of this name
    $password = "CI504_Tester";  //shouldn't really be in plain text
    $db="knc23_CI504_Assessment_Co-op_Housing";     

    $mysqli = new mysqli($servername, $username,$password,$db);
    
    // check connection 
    if ($mysqli->connect_errno) {
        printf("Connect failed why oh why: %s\n", $mysqli->connect_error);
        exit();
    }

        $ID = $mysqli->query("SELECT MAX(memberID) AS currentMaxMemberID FROM tMember;");
        $searchRows = $ID->fetch_assoc();
        $currentMaxMemberID = $searchRows['currentMaxMemberID'] ?? 0;

        $memberID = $currentMaxMemberID + 1;
        $memberFName = improve_input($_POST['memberFName']);
        $memberLName = improve_input($_POST['memberLName']);
        $memberDob = improve_input($_POST['memberDob']);
        $memberTel = improve_input($_POST['memberTel']);
        $memberType = "APPLICANT";
        $memberEmail = improve_input($_POST['memberEmail']);

        echo "<p>Attempting to insert with ID $memberID </p>";

        $insertMemberSQL = "INSERT INTO tMember (memberID, memberFName, memberSName, memberBDay, memberTel, memberType, memberEmail) 
                            VALUES ($memberID, '$memberFName', '$memberLName', '$memberDob', '$memberTel', '$memberType', '$memberEmail')";
        if($mysqli->query($insertMemberSQL) === TRUE) {
            echo "Member added to database successfully";
        } else {
            echo "Error: ". $mysqli->error;
        }
        //$addMemberSQL = $find->prepare($insertMemberSQL);

    //close connection
    $mysqli->close();
}

function submitWorkForm(){

    echo "<h3>submitWorkForm() called</h3>";
    
    //connection variables - you'll need to change these to match YOUR own database
    //also the queries will need to change, to match YOUR database
    //because this page is on this server
    $servername = "brighton";
    //need to have a specific user (add in User Mgr from MySQL in dashboard)
    $username = "knc23_CI504_Tester";
    //need to have a database of this name
    $password = "CI504_Tester";  //shouldn't really be in plain text
    $db="knc23_CI504_Assessment_Co-op_Housing";     

    $mysqli = new mysqli($servername, $username,$password,$db);
    
    // check connection 
    if ($mysqli->connect_errno) {
        printf("Connect failed why oh why: %s\n", $mysqli->connect_error);
        exit();
    }

        $ID = $mysqli->query("SELECT MAX(workRecordID) AS currentMaxWorkRecordID FROM tWorkRecord;");
        $searchRows = $ID->fetch_assoc();
        $currentMaxWorkRecordID = $searchRows['currentMaxWorkRecordID'] ?? 0;

        $workRecordID = $currentMaxWorkRecordID + 1;
        $memberID = improve_input($_POST['memberID']);
        $workDate = improve_input($_POST['workDate']);
        $workCode = improve_input($_POST['workCode']);
        $workHours = improve_input($_POST['workHours']);
        $workDesc = improve_input($_POST['workDesc']);

        echo "<p>Attempting to insert with ID $workRecordID </p>";

        $insertWorkSQL = "INSERT INTO tWorkRecord (workRecordID, memberID, workDate, workCode, workHours, workDesc)
                            VALUES($workRecordID, '$memberID', '$workDate', '$workCode', '$workHours', '$workDesc')";
        if($mysqli->query($insertWorkSQL) === TRUE) {
            echo "Work record added to database successfully";
        } else {
            echo "Error: ". $mysqli->error;
        }

    //close connection
    $mysqli->close();
}

function submitTenancyForm(){

    echo "<h3>submitTenancyForm() called</h3>";
    
    //connection variables - you'll need to change these to match YOUR own database
    //also the queries will need to change, to match YOUR database
    //because this page is on this server
    $servername = "brighton";
    //need to have a specific user (add in User Mgr from MySQL in dashboard)
    $username = "knc23_CI504_Tester";
    //need to have a database of this name
    $password = "CI504_Tester";  //shouldn't really be in plain text
    $db="knc23_CI504_Assessment_Co-op_Housing";     

    $mysqli = new mysqli($servername, $username,$password,$db);
    
    // check connection 
    if ($mysqli->connect_errno) {
        printf("Connect failed why oh why: %s\n", $mysqli->connect_error);
        exit();
    }

        $ID = $mysqli->query("SELECT MAX(tenancyID) AS currentMaxTenancyID FROM tTenancy;");
        $searchRows = $ID->fetch_assoc();
        $currentMaxTenancyID = $searchRows['currentMaxTenancyID'] ?? 0;

        $tenancyID = $currentMaxTenancyID + 1;
        $memberID = improve_input($_POST['memberID']);
        $accomID = improve_input($_POST['accomID']);
        $startDate = improve_input($_POST['startDate']);
        $endDate = improve_input($_POST['endDate']);

        echo "<p>Attempting to insert with ID $tenancyID </p>";

        $insertTenancySQL = "INSERT INTO tTenancy (tenancyID, memberID, accomID, startDate, endDate) 
                            VALUES($tenancyID, '$memberID', '$accomID', '$startDate', '$endDate')";
        if($mysqli->query($insertTenancySQL) === TRUE) {
            echo "Tenancy added to database successfully";
        } else {
            echo "Error: ". $mysqli->error;
        }

    //close connection
    $mysqli->close();
}

function submitPaymentForm(){

    echo "<h3>submitPaymentForm() called</h3>";
    
    //connection variables - you'll need to change these to match YOUR own database
    //also the queries will need to change, to match YOUR database
    //because this page is on this server
    $servername = "brighton";
    //need to have a specific user (add in User Mgr from MySQL in dashboard)
    $username = "knc23_CI504_Tester";
    //need to have a database of this name
    $password = "CI504_Tester";  //shouldn't really be in plain text
    $db="knc23_CI504_Assessment_Co-op_Housing";     

    $mysqli = new mysqli($servername, $username,$password,$db);
    
    // check connection 
    if ($mysqli->connect_errno) {
        printf("Connect failed why oh why: %s\n", $mysqli->connect_error);
        exit();
    }

        $ID = $mysqli->query("SELECT MAX(paymentID) AS currentMaxPaymentID FROM tPayment;");
        $searchRows = $ID->fetch_assoc();
        $currentMaxPaymentID = $searchRows['currentMaxPaymentID'] ?? 0;

        $paymentID = $currentMaxPaymentID + 1;
        $tenancyID = improve_input($_POST['tenancyID']);
        $paymentDate = improve_input($_POST['paymentDate']);
        $paymentType = improve_input($_POST['paymentType']);
        $paymentRefNo = improve_input($_POST['paymentRefNo']);
        $paymentAmount = improve_input($_POST['paymentAmount']);
        $periodPayingFor = improve_input($_POST['periodPayingFor']);
        $receiverBankName = improve_input($_POST['receiverBankName']);
        $receiverAccNo = improve_input($_POST['receiverAccNo']);
        $transactionCode = improve_input($_POST['transactionCode']);
        $cardLast4Digits = improve_input($_POST['cardLast4Digits']);
        $cardBrand = improve_input($_POST['cardBrand']);
        $cardType = improve_input($_POST['cardType']);

        echo "<p>Attempting to insert with ID $paymentID </p>";

        $insertPaymentSQL = "INSERT INTO tPayment (paymentID, tenancyID, paymentDate, paymentType, paymentRefNo, paymentAmount, periodPayingFor, receiverBankName, receiverAccNo, transactionCode, cardLast4Digits, cardBrand, cardType)
                            VALUES($paymentID, '$tenancyID', '$paymentDate', '$paymentType', '$paymentRefNo', '$paymentAmount', '$periodPayingFor', '$receiverBankName', '$receiverAccNo', '$transactionCode', '$cardLast4Digits', '$cardBrand', '$cardType')";
        if($mysqli->query($insertPaymentSQL) === TRUE) {
            echo "Payment added to database successfully";
        } else {
            echo "Error: ". $mysqli->error;
        }

    //close connection
    $mysqli->close();
}
 
echo "</body></html>";
?>
