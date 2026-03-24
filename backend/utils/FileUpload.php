<?php
// ============================================================
// Chapter 3.1 - Write to Files
// Chapter 3.2 - Read from Files
// Chapter 3.3 - Create Directories
// Chapter 3.4 - Upload Files
// Chapter 3.5 - Rename and Delete Files
// ============================================================

require_once __DIR__ . "/../config/constants.php";

class FileUpload {

    // -------------------------------------------------------
    // Chapter 3.4 - Handle file upload from HTML form
    // The form must have: enctype="multipart/form-data"
    // -------------------------------------------------------
    public static function uploadFoodImage($file_input_name) {

        // Check if a file was submitted via the form
        // $_FILES is the PHP superglobal for uploaded files
        if (!isset($_FILES[$file_input_name]) ||
            $_FILES[$file_input_name]["error"] === UPLOAD_ERR_NO_FILE) {
            return null; // no file uploaded, that's ok
        }

        $file = $_FILES[$file_input_name];

        // Chapter 2.2 - Validate the uploaded file
        $errors = [];

        // Check for upload errors
        if ($file["error"] !== UPLOAD_ERR_OK) {
            $errors[] = "File upload error code: " . $file["error"];
        }

        // Chapter 1.8 - Numbers: check file size
        if ($file["size"] > MAX_FILE_SIZE) {
            $errors[] = "File is too large. Maximum size is 2MB.";
        }

        // Check allowed file types (MIME type check)
        // Chapter 2.1 - Conditionals + in_array()
        if (!in_array($file["type"], ALLOWED_TYPES)) {
            $errors[] = "Only JPG, PNG and GIF images are allowed.";
        }

        if (!empty($errors)) {
            return ["error" => implode(" ", $errors)];
        }

        // Chapter 3.3 - Create the uploads directory if it doesn't exist
        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0755, true); // create recursively
        }

        // Chapter 1.7 - Manipulate Strings: generate a unique filename
        // Use the original extension + unique ID to avoid conflicts
        $extension     = pathinfo($file["name"], PATHINFO_EXTENSION);
        $extension     = strtolower($extension); // normalize to lowercase
        $new_filename  = "food_" . uniqid() . "." . $extension;
        $destination   = UPLOAD_DIR . $new_filename;

        // Chapter 3.4 - Move the uploaded file to our uploads folder
        if (move_uploaded_file($file["tmp_name"], $destination)) {
            return ["filename" => $new_filename]; // return just the filename
        }

        return ["error" => "Failed to save the uploaded file."];
    }

    // -------------------------------------------------------
    // Chapter 3.5 - Delete a file from the uploads folder
    // Called when a food item is deleted
    // -------------------------------------------------------
    public static function deleteImage($filename) {
        if (empty($filename)) return false;

        $filepath = UPLOAD_DIR . $filename;

        // Chapter 3.2 - Check if the file exists before trying to delete
        if (file_exists($filepath)) {
            return unlink($filepath); // delete the file
        }
        return false;
    }

    // -------------------------------------------------------
    // Chapter 3.5 - Rename a file
    // Called when a food item's image is replaced
    // -------------------------------------------------------
    public static function renameImage($old_filename, $new_extension) {
        if (empty($old_filename)) return false;

        $old_path     = UPLOAD_DIR . $old_filename;
        $new_filename = "food_" . uniqid() . "." . strtolower($new_extension);
        $new_path     = UPLOAD_DIR . $new_filename;

        if (file_exists($old_path)) {
            // Chapter 3.5 - rename() moves/renames a file
            if (rename($old_path, $new_path)) {
                return $new_filename;
            }
        }
        return false;
    }

    // -------------------------------------------------------
    // Chapter 3.1 - Write a log entry to the log file
    // Chapter 3.2 - Read the log file content
    // -------------------------------------------------------
    public static function writeLog($message) {
        // Chapter 3.3 - Create logs directory if missing
        $log_dir = dirname(LOG_FILE);
        if (!is_dir($log_dir)) {
            mkdir($log_dir, 0755, true);
        }

        // Chapter 3.1 - Write (append) to a file using file_put_contents
        $entry = "[" . date("Y-m-d H:i:s") . "] " . $message . PHP_EOL;
        file_put_contents(LOG_FILE, $entry, FILE_APPEND | LOCK_EX);
    }

    // Chapter 3.2 - Read the last N lines of the log file
    public static function readLog($lines = 50) {
        // Chapter 3.2 - Check file exists before reading
        if (!file_exists(LOG_FILE)) {
            return "No log entries yet.";
        }

        // Chapter 3.2 - fopen + fread to read file content
        $handle  = fopen(LOG_FILE, "r");
        $content = fread($handle, filesize(LOG_FILE));
        fclose($handle);

        // Chapter 1.7 - Manipulate Strings: get last N lines
        $all_lines = explode(PHP_EOL, trim($content));
        $last_lines = array_slice($all_lines, -$lines);
        return implode(PHP_EOL, $last_lines);
    }
}
?>
