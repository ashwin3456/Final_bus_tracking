<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bus_id = $_POST['bus_id'];
    $lat = $_POST['latitude'];
    $lng = $_POST['longitude'];

    $sql = "INSERT INTO locations (bus_id, latitude, longitude) 
            VALUES ('$bus_id', '$lat', '$lng')";
    if ($conn->query($sql)) {
        echo json_encode(["status"=>"success"]);
    } else {
        echo json_encode(["status"=>"error", "message"=>$conn->error]);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $bus_id = $_GET['bus_id'];
    $res = $conn->query("SELECT * FROM locations WHERE bus_id=$bus_id ORDER BY updated_at DESC LIMIT 1");
    echo json_encode($res->fetch_assoc());
}
?>
