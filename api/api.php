<?php
    require_once __DIR__ . ("/../config/db.php");

    if(isset($_POST['program'])) {
        $program = $_POST['program'];
        $program = stripslashes($program);
        $uniqid = sha1(uniqid(rand(),true),false);

        // delete data
        if($program == "delete_data"){
            $id = $_POST['id'];
            $sqldelete = "DELETE FROM student WHERE student_endcodeid = '$id' ";
            $query_sql = $conn->query($sqldelete);
            if($query_sql){
                echo "delete_success";
            } else {
                echo "error";
            }
            
        // add data
        } else if($program == "insert_data"){
            $uname = $_POST['uname'];
            $tel = $_POST['tel'];
            $email = $_POST['email'];
            $sqlInsertData = "INSERT INTO student(
                `student_endcodeid`,
                `student_name`,
                `student_tel`,
                `student_email`
            )
            VALUES('$uniqid','$uname','$tel','$email')";
            $query_sql = $conn->query($sqlInsertData);

            if($query_sql){
                echo "insert_success";
            } else {
                echo "error";
            }

        // edit data
        } else if($program == "edit_data"){
            $endcoedid = $_POST['endcodeid'];
            $sqlEditData = "SELECT
            `student_endcodeid`,
            `student_name`,
            `student_tel`,
            `student_email`
        FROM
            `student`
        WHERE
            `student_endcodeid`='$endcoedid' ";
            $query_sql = $conn->query($sqlEditData);
            $rowsql = mysqli_fetch_assoc($query_sql);
            if($query_sql){
                $return_arr[] = array("student_name"=> $rowsql['student_name'], "student_tel"=> $rowsql['student_tel'],
                "student_email"=> $rowsql['student_email'], "student_endcodeid"=> $rowsql['student_endcodeid']);
                echo json_encode($return_arr);
            } else {
                echo "error";
            }
        

        // save edit data
        } else if ($program == "save_edit_data"){
            $id_data = $_POST['id_data'];
            $uname = $_POST['uname'];
            $tel = $_POST['tel'];
            $email = $_POST['email'];

            $sqlSaveEditData =" UPDATE
                `student`
            SET
                `student_name` = '$uname',
                `student_tel` = '$tel',
                `student_email` = '$email'
            WHERE
                `student_endcodeid` = '$id_data' ";
            $query_sql = $conn->query($sqlSaveEditData);
            if($query_sql){
                echo "save_edit_success";
            } else {
                echo "error";
            }

        } else {
            echo "Server Error";
        }

    }
?>