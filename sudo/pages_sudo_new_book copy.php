<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('assets/config/config.php');
include('assets/config/checklogin.php');
check_login();

$length = 6;    
$Number = substr(str_shuffle('0123456789'), 1, $length);

if (isset($_POST['add_book'])) {
    $error = 0;
    $required_fields = [
        'b_title' => 'Book title cannot be empty',
        'b_author' => 'Book author cannot be empty',
        'b_isbn_no' => 'Book ISBN number cannot be empty',
        'b_publisher' => 'Book publisher cannot be empty',
        'b_copies' => 'Number of copies cannot be empty',
        'bc_name' => 'Book category must be selected'
    ];

    foreach ($required_fields as $field => $message) {
        if (empty($_POST[$field])) {
            $error = 1;
            $err = $message;
            break;
        }
    }

    if (!$error) {
        $b_isbn_no = mysqli_real_escape_string($mysqli, trim($_POST['b_isbn_no']));

        $sql = "SELECT * FROM iL_Books WHERE b_isbn_no='$b_isbn_no'";
        $res = mysqli_query($mysqli, $sql);

        if (mysqli_num_rows($res) > 0) {
            $err = "ISBN number already exists";
        } else {
            $b_title = $_POST['b_title'];
            $b_author = $_POST['b_author'];
            $b_publisher = $_POST['b_publisher'];
            $bc_id = $_POST['bc_id'];
            $bc_name = $_POST['bc_name'];
            $b_status = 'Available';
            $b_summary = $_POST['b_summary'];   
            $b_copies = (int)$_POST['b_copies'];

            // Image upload
            $uploadOk = 1;
            $target_dir = __DIR__ . "/assets/img/books/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }

            $tmp_file = $_FILES["b_coverimage"]["tmp_name"];
            $file_name = basename($_FILES["b_coverimage"]["name"]);
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $mime_type = mime_content_type($tmp_file);
            $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];
            $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif'];

            if (!getimagesize($tmp_file)) {
                $err = "Uploaded file is not a valid image.";
                $uploadOk = 0;
            } elseif ($_FILES["b_coverimage"]["size"] > 5 * 1024 * 1024) {
                $err = "Image too large. Max size 5MB.";
                $uploadOk = 0;
            } elseif (!in_array($file_ext, $allowed_exts) || !in_array($mime_type, $allowed_mimes)) {
                $err = "Only JPG, PNG, and GIF files are allowed.";
                $uploadOk = 0;
            }

            if ($uploadOk) {
                $new_filename = uniqid('book_', true) . '.' . $file_ext;
                $target_file = $target_dir . $new_filename;

                if (move_uploaded_file($tmp_file, $target_file)) {
                    $b_coverimage = $new_filename;

                    $query = "INSERT INTO iL_Books (b_title, b_copies, b_author, b_isbn_no, b_publisher, bc_id, bc_name, b_status, b_summary, b_coverimage) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $stmt = $mysqli->prepare($query);
                    $stmt->bind_param('sissssssss', $b_title, $b_copies, $b_author, $b_isbn_no, $b_publisher, $bc_id, $bc_name, $b_status, $b_summary, $b_coverimage);
                    if ($stmt->execute()) {
                        $success = "Book Added Successfully.";
                    } else {
                        $err = "Database error: " . $mysqli->error;
                        unlink($target_file);
                    }
                } else {
                    $err = "Failed to upload the image.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include("assets/inc/head.php"); ?>
<body>
<?php include("assets/inc/nav.php"); ?>
<?php include("assets/inc/sidebar.php"); ?>

<div id="page_content">
    <div id="page_content_inner">
        <div class="md-card">
            <div class="md-card-content">
                <h3 class="heading_a">Add Book</h3>
                <?php if (isset($err)): ?>
                    <div class="uk-alert uk-alert-danger"><?php echo $err; ?></div>
                <?php endif; ?>
                <?php if (isset($success)): ?>
                    <div class="uk-alert uk-alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data">
                    <div class="uk-grid" data-uk-grid-margin>
                        <div class="uk-width-medium-1-2">
                            <label>Book Title</label>
                            <input type="text" name="b_title" class="md-input" required value="<?= htmlspecialchars($_POST['b_title'] ?? '') ?>">

                            <label>ISBN No</label>
                            <input type="text" name="b_isbn_no" class="md-input" required value="<?= htmlspecialchars($_POST['b_isbn_no'] ?? 'ISBN 0-13-' . $Number . '-1') ?>">

                            <label>Author</label>
                            <input type="text" name="b_author" class="md-input" required value="<?= htmlspecialchars($_POST['b_author'] ?? '') ?>">
                        </div>

                        <div class="uk-width-medium-1-2">
                            <label>Publisher</label>
                            <input type="text" name="b_publisher" class="md-input" required value="<?= htmlspecialchars($_POST['b_publisher'] ?? '') ?>">

                            <label>Copies</label>
                            <input type="number" name="b_copies" class="md-input" min="1" required value="<?= htmlspecialchars($_POST['b_copies'] ?? 1) ?>">

                            <label>Category</label>
                            <select name="bc_name" class="md-input" required onChange="getBookId(this.value);">
                                <option value="">Select Category</option>
                                <?php
                                $ret = "SELECT * FROM iL_BookCategories"; 
                                $stmt = $mysqli->prepare($ret);
                                $stmt->execute();
                                $res = $stmt->get_result();
                                while ($row = $res->fetch_object()) {
                                    $selected = ($_POST['bc_name'] ?? '') == $row->bc_name ? 'selected' : '';
                                    echo "<option value='$row->bc_name' $selected>$row->bc_name</option>";
                                }
                                ?>
                            </select>
                            <input type="hidden" name="bc_id" id="BookCategoryID" value="<?= htmlspecialchars($_POST['bc_id'] ?? '') ?>">
                        </div>

                        <div class="uk-width-1-1">
                            <label>Book Cover Image</label>
                            <input type="file" name="b_coverimage" class="md-input" required accept="image/*">
                            <small class="uk-text-muted">Allowed: JPG, JPEG, PNG, GIF (Max 5MB)</small>
                        </div>

                        <div class="uk-width-1-1">
                            <label>Summary</label>
                            <textarea name="b_summary" class="md-input" rows="5" required><?= htmlspecialchars($_POST['b_summary'] ?? '') ?></textarea>
                        </div>

                        <div class="uk-width-1-1 uk-margin-top">
                            <input type="submit" name="add_book" class="md-btn md-btn-success" value="Add Book">
                            <input type="reset" class="md-btn md-btn-danger" value="Clear Form">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function getBookId(val) {
    let id = val.toLowerCase().replace(/\s+/g, '_');
    document.getElementById("BookCategoryID").value = id;
}
</script>
</body>
</html>
