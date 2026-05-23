<?php
include "database.php";

if(isset($_POST['submit'])) {

    $allowed = ['jpg','jpeg','png','gif'];
    $folder = "uploads/";

    if(!is_dir($folder)) mkdir($folder, 0755, true);

    $stmt = $conn->prepare(
        "INSERT INTO images (channel, file_name, file_path, wish_group) 
         VALUES (?, ?, ?, ?)"
    );

    foreach($_FILES['images']['name'] as $i => $name) {

        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        if(in_array($ext, $allowed) && $_FILES['images']['error'][$i] == 0) {

            $newName = uniqid() . "." . $ext;
            $path = $folder . $newName;

            if(move_uploaded_file($_FILES['images']['tmp_name'][$i], $path)) {

                $stmt->bind_param("ssss",
                    $_POST['channel'],
                    $newName,
                    $path,
                    $_POST['wish_group']
                );

                $stmt->execute();
            }
        }
    }

    $stmt->close();
}
?>