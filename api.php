<?php

session_start();

if(isset($_GET['action']) &&
    $_GET['action'] === 'get_csrf') 
    {
        if (!isset($_SESSION['csrf_token'])) 
        {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        echo json_encode([
            "success" => true,
            "csrf_token" => $_SESSION['csrf_token']
        ]);

        exit;
    }

header("Content-Type: application/json");
$headerCsrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

include "config.php";

//request methods

$method = $_SERVER['REQUEST_METHOD'];

//GET
    if ($method === "GET") 
    {
        if (!isset($_SESSION['csrf_token']) ||
                $headerCsrf !== $_SESSION['csrf_token'])
            {
                echo json_encode([
                    "success" => false,
                    "message" => "Invalid CSRF Token"
                ]);
                exit;
            }
        $sql ="SELECT * FROM appointments ORDER BY id DESC";

        $result = mysqli_query($conn, $sql);

        $appointments = [];

        while($row = mysqli_fetch_assoc($result))
        {
            $appointments[] = $row;
        }

        echo json_encode([
            "success" => true,
            "data" => $appointments
        ]);
        exit;
    }

    // read JSON input

    $data = json_decode(file_get_contents("php://input"),true);
    
    if(!$data)
        {
            $data = [];
        }

    //csrf validation

   if(!isset($data['csrf_token']) || !isset($_SESSION['csrf_token']) || 
                                       $data['csrf_token'] !== $_SESSION['csrf_token']) 
    {
        echo json_encode([
            "success" => false,
            "message" => "Invalid CSRF Token"
        ]);
        exit;
    }

    //validation function
    function validateInput($data)
    {
        if (
            empty($data['patient_name']) ||
            empty($data['email']) ||
            empty($data['mobile']) ||
            empty($data['doctor_name']) ||
            empty($data['appointment_date']) ||
            empty($data['appointment_time'])
        ) {
            return "All fields are required";
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return "Invalid email format";
        }

        if (strlen($data['mobile']) != 10) {
            return "Mobile number must contain 10 digits";
        }

        if ($data['appointment_date'] < date("Y-m-d")) {
            return "Appointment date cannot be past date";
        }
        return "";
    }

    //POST
    if ($method === "POST") 
    {
        $error = validateInput($data);

        if ($error) {
            echo json_encode([
                "success" => false,
                "message" => $error
            ]);
            exit;
        }

        //prevent double booking
        $check = "SELECT id
                  FROM appointments
                  WHERE doctor_name = ?
                  AND appointment_date = ?
                  AND appointment_time = ?";

        $stmt = mysqli_prepare($conn, $check);

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $data['doctor_name'],
            $data['appointment_date'],
            $data['appointment_time']
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) 
        {

            echo json_encode([
                "success" => false,
                "message" => "Slot Already Booked"
            ]);

            exit;
        }

        //Appointment limit per day

        $limitSql = "SELECT COUNT(*) total
                     FROM appointments
                     WHERE doctor_name=?
                     AND appointment_date=?";

        $stmt = mysqli_prepare($conn,$limitSql);

        mysqli_stmt_bind_param($stmt, "ss",
                            $data['doctor_name'],
                            $data['appointment_date']
                            );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        $countData = mysqli_fetch_assoc($result);
            
        if($countData['total'] >= 20)
        {
                echo json_encode([
                                "success" => false,
                                "message" => "Daily Appointment Limit Reached"
                            ]);
                exit;
        }

        //insert appointment

        $sql = "INSERT INTO appointments(
                            patient_name,
                            email,
                            mobile,
                            doctor_name,
                            appointment_date,
                            appointment_time
                        )
                VALUES (?,?,?,?,?,?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssss",
            $data['patient_name'],
            $data['email'],
            $data['mobile'],
            $data['doctor_name'],
            $data['appointment_date'],
            $data['appointment_time']
        );

        if (mysqli_stmt_execute($stmt)) 
        {
            echo json_encode([
                "success" => true,
                "message" => "Appointment Created Successfully"
            ]);
        } 
        else 
        {
            echo json_encode([
                "success" => false,
                "message" => "Database Error"
            ]);
        }

        exit;
    }

        // PUT ---- update appointment / status
        if ($method === "PUT") {

        if (isset($data['status'])) 
        {
            $sql = "UPDATE appointments
                    SET status = ?
                    WHERE id = ?";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "si",
                $data['status'],
                $data['id']
            );

            mysqli_stmt_execute($stmt);

            echo json_encode([
                "success" => true,
                "message" => "Status Updated"
            ]);

            exit;
        }

            //full update
            $error = validateInput($data);

            if ($error) 
            {
                echo json_encode([
                    "success" => false,
                    "message" => $error
                ]);

                exit;
            }

            $sql = "UPDATE appointments
                    SET
                    patient_name = ?,
                    email = ?,
                    mobile = ?,
                    doctor_name = ?,
                    appointment_date = ?,
                    appointment_time = ?
                    WHERE id = ?";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssssssi",
                $data['patient_name'],
                $data['email'],
                $data['mobile'],
                $data['doctor_name'],
                $data['appointment_date'],
                $data['appointment_time'],
                $data['id']
            );

            if (mysqli_stmt_execute($stmt)) 
            {
                echo json_encode([
                    "success" => true,
                    "message" => "Appointment Updated Successfully"
                ]);
            } 
            else 
            {
                echo json_encode([
                    "success" => false,
                    "message" => "Database Error"
                ]);
            }

            exit;
        }

        //delete
        if ($method === "DELETE") 
        {
            if (empty($data['id'])) 
            {
                echo json_encode([
                    "success" => false,
                    "message" => "Appointment ID Required"
                ]);

                exit;
            }

            $sql = "DELETE FROM appointments
                    WHERE id = ?";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "i",
                $data['id']
            );

            if (mysqli_stmt_execute($stmt)) 
            {
                echo json_encode([
                    "success" => true,
                    "message" => "Appointment Deleted Successfully"
                ]);

            } 
            else 
            {
                echo json_encode([
                    "success" => false,
                    "message" => "Database Error"
                ]);
            }
            exit;
        }     

?>