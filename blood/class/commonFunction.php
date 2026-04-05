<?php

class commonFunction 
{
    public $_key=12345699999;
    function alert_display($type,$message)
    {
        ?>
        <div class="alert alert-<?= $type ?> alert-dismissible fade show" role="alert">
        <strong><?php echo $message; ?></strong> 
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <?php
    }

    public function date_format1($_value)
    {
        if($_value)
            return date("d-m-Y", strtotime($_value));
        else
            return "-";
    }

    public function date_format2($_value)
    {
        if($_value)
            return date("d/m/Y", strtotime($_value));
        else
            return "-";
    }

    public function date_time_format1($_value)
    {
        if($_value)
            return date("d-m-Y h:i:s A", strtotime($_value));
        else
            return "-";
    }

    public function alert($_msg)
    {
        ?>
        <script>
            alert("<?php echo $_msg; ?>");
        </script>
        <?php
    }

    public function redirect($_url)
    {
        ?>
        <meta http-equiv="refresh" content="0; url=<?php echo $_url; ?>">
        <?php
    }

    function upload_file($file, $destination_folder, $rename_prefix = "", $max_size_mb = 1, $allowed_types = ['jpg','jpeg','png','gif'], $previous_file = "") 
    {
        $response = [
            "status" => false,
            "message" => "",
            "filename" => ""
        ];

        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            $response['message'] = "No file uploaded or upload error.";
            return $response;
        }

        $temp_name = $file['tmp_name'];
        $original_name = basename($file['name']);
        $file_size = $file['size'];
        $file_ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

        // Validate file type
        if (!in_array($file_ext, $allowed_types)) {
            $response['message'] = "Invalid file format. Allowed types: " . implode(", ", $allowed_types);
            return $response;
        }

        // Validate file size
        $max_size_bytes = $max_size_mb * 1024 * 1024;
        if ($file_size > $max_size_bytes) {
            $response['message'] = "File too large. Max size is $max_size_mb MB.";
            return $response;
        }

        // Rename file
        $unique_name = time() . "_" . $rename_prefix . "." . $file_ext;
        $target_path = rtrim($destination_folder, "/") . "/" . $unique_name;

        // Upload file
        if (move_uploaded_file($temp_name, $target_path)) {
            // Delete previous file if it exists
            if (!empty($previous_file)) {
                $old_file_path = rtrim($destination_folder, "/") . "/" . $previous_file;
                if (file_exists($old_file_path)) {
                    @unlink($old_file_path); // Use @ to suppress warnings
                }
            }
            $response['status'] = true;
            $response['message'] = "File uploaded successfully.";
            $response['filename'] = $unique_name;
        } else {
            $response['message'] = "Error moving uploaded file.";
        }

        return $response;
    }

    public function image_show($path,$img_name,$size)
    {
        if($img_name)
        {
            $img_url=$path.$img_name;

            if(file_exists($img_url))
            {
                ?>
                    <img src="<?= $img_url ?>" style="width:<?php echo $size; ?>px;">
                <?php
            }
        }
    }

    public function file_link_show($path,$file_name)
    {
        if($file_name)
        {
            $file_url=$path.$file_name;

            if(file_exists($file_url))
            {
                ?>
                    <a href="<?= $file_url ?>" target="_blank">Link</a>
                <?php
            }
        }
    } 

    public function delete_file_link_show($path,$file_name,$id,$page_url)
    {
        if($file_name)
        {
            $file_url=$path.$file_name;

            if(file_exists($file_url))
            {
                ?>
                    <a href="<?php echo $page_url; ?>?action=delete_file&id=<?= $id ?>" onclick="return confirm('Are you sure delete this file')" >Delete this file</a>
                <?php
            }
        }
    }

    public function show_delete_btn($page_url,$id)
    {
        ?>
            <a class="btn btn-danger btn-sm" href="<?php echo $page_url; ?>?action=delete&id=<?= $id ?>" onclick="return confirm('Are you sure delete this record')" >Delete</a> 
        <?php
    }

    public function show_edit_btn($page_url,$id)
    {
        ?>
        <a class="btn btn-success btn-sm" href="<?php echo $page_url; ?>?id=<?= $id ?>">Edit</a>
        <?php
    }

    public function show_show_btn($page_url,$id)
    {
        ?>
        <a class="btn btn-primary btn-sm" href="<?php echo $page_url; ?>?id=<?= $id ?>">Show</a>
        <?php
    }

    public function blood_compatibility_check($donor_blood, $recipient_blood)
    {
        $compatible = [
            'O-' => ['O-', 'O+', 'A-', 'A+', 'B-', 'B+', 'AB-', 'AB+'],
            'O+' => ['O+', 'A+', 'B+', 'AB+'],
            'A-' => ['A-', 'A+', 'AB-', 'AB+'],
            'A+' => ['A+', 'AB+'],
            'B-' => ['B-', 'B+', 'AB-', 'AB+'],
            'B+' => ['B+', 'AB+'],
            'AB-' => ['AB-', 'AB+'],
            'AB+' => ['AB+']
        ];
        
        return in_array($recipient_blood, $compatible[$donor_blood]);
    }

    public function days_since_last_donation($last_donation_date)
    {
        if (!$last_donation_date) {
            return 'Never donated';
        }
        
        $last_date = new DateTime($last_donation_date);
        $today = new DateTime();
        $interval = $today->diff($last_date);
        
        return $interval->days . ' days ago';
    }

    public function can_donate($last_donation_date, $min_days = 56)
    {
        if (!$last_donation_date) {
            return true;
        }
        
        $last_date = new DateTime($last_donation_date);
        $today = new DateTime();
        $interval = $today->diff($last_date);
        
        return $interval->days >= $min_days;
    }
}
?>