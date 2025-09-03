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

<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<?php
    include("assets/inc/head.php");
?>

<body class="disable_transitions sidebar_main_open sidebar_main_swipe">
    <!-- main header and sidebar includes -->
    <!-- main header -->
    <?php 
        include("assets/inc/nav.php");
    ?>
    <!-- main header end -->
    <!-- main sidebar -->
    <?php
        include("assets/inc/sidebar.php");
    ?>
    <!-- main sidebar end -->

    <div id="page_content">
        <div id="top_bar">
            <ul id="breadcrumbs">
                <li><a href="pages_sudo_dashboard.php">Dashboard</a></li>
                <li><a href="#">Book Inventory</a></li>
                <li><span>Add Book</span></li>
            </ul>
        </div>

        <div id="page_content_inner">
            <div class="md-card">
                <div class="md-card-content">
                    <h3 class="heading_a">Please Fill All Fields</h3>
                    <hr>
                    <?php if(isset($err)) { ?>
                        <div class="uk-alert uk-alert-danger"><?php echo $err; ?></div>
                    <?php } ?>
                    <?php if(isset($success)) { ?>
                        <div class="uk-alert uk-alert-success"><?php echo $success; ?></div>
                    <?php } ?>
                    
                    <form method="post" enctype="multipart/form-data">
                        <div class="uk-grid" data-uk-grid-margin>
                            <!-- Left Column -->
                            <div class="uk-width-medium-1-2">
                                <div class="uk-form-row">
                                    <label>Book Title <span class="req">*</span></label>
                                    <input type="text" required name="b_title" class="md-input" value="<?php echo isset($_POST['b_title']) ? htmlspecialchars($_POST['b_title']) : ''; ?>">
                                </div>
                                
                                <div class="uk-form-row">
                                    <label>Book ISBN No <span class="req">*</span></label>
                                    <input type="text" required name="b_isbn_no" class="md-input label-fixed" value="<?php echo isset($_POST['b_isbn_no']) ? htmlspecialchars($_POST['b_isbn_no']) : 'ISBN 0-13-'.$Number.'-1'; ?>">
                                </div>
                                
                                <div class="uk-form-row">
                                    <label>Book Author <span class="req">*</span></label>
                                    <input type="text" required name="b_author" class="md-input" value="<?php echo isset($_POST['b_author']) ? htmlspecialchars($_POST['b_author']) : ''; ?>">
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="uk-width-medium-1-2">
                                <div class="uk-form-row">
                                    <label>Book Publisher <span class="req">*</span></label>
                                    <input type="text" required name="b_publisher" class="md-input" value="<?php echo isset($_POST['b_publisher']) ? htmlspecialchars($_POST['b_publisher']) : ''; ?>">
                                </div>

                                <div class="uk-form-row">
                                    <label>Number Of Copies <span class="req">*</span></label>
                                    <input type="number" min="1" required name="b_copies" class="md-input" value="<?php echo isset($_POST['b_copies']) ? (int)$_POST['b_copies'] : 1; ?>">
                                </div>
                                
                                <div class="uk-form-row">
                                    <label>Book Category <span class="req">*</span></label>
                                    <select required onChange="getBookId(this.value);" name="bc_name" class="md-input">
                                        <option value="">Select Book Category</option>
                                        <?php
                                            $ret = "SELECT * FROM iL_BookCategories"; 
                                            $stmt = $mysqli->prepare($ret);
                                            $stmt->execute();
                                            $res = $stmt->get_result();
                                            while($row = $res->fetch_object()) {
                                                $selected = (isset($_POST['bc_name']) && $_POST['bc_name'] == $row->bc_name) ? 'selected' : '';
                                                echo "<option value='$row->bc_name' $selected>$row->bc_name</option>";
                                            }
                                        ?>
                                    </select>
                                </div>
                                
                                <input type="hidden" id="BookCategoryID" name="bc_id" value="<?php echo isset($_POST['bc_id']) ? htmlspecialchars($_POST['bc_id']) : ''; ?>">
                            </div>

                            <!-- Full Width Fields -->
                            <div class="uk-width-medium-2-2">
                                <div class="uk-form-row">
                                    <label>Book Cover Image <span class="req">*</span></label>
                                    <div class="uk-file-upload">
                                        <input type="file" id="b_coverimage" name="b_coverimage" required accept="image/*">
                                    </div>
                                    <div class="uk-text-small uk-text-muted">Allowed formats: JPG, JPEG, PNG, GIF (Max 5MB)</div>
                                </div>
                            </div>

                            <div class="uk-width-medium-2-2">
                                <div class="uk-form-row">
                                    <label>Book Summary <span class="req">*</span></label>
                                    <textarea cols="30" rows="10" class="md-input" name="b_summary" required><?php echo isset($_POST['b_summary']) ? htmlspecialchars($_POST['b_summary']) : ''; ?></textarea>
                                </div>
                            </div>

                            <div class="uk-width-medium-2-2">
                                <div class="uk-form-row">
                                    <div class="uk-input-group">
                                        <input type="submit" class="md-btn md-btn-success" name="add_book" value="Add Book">
                                        <input type="reset" class="md-btn md-btn-danger" value="Clear Form">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    function getBookId(val) {
        // Convert category name to ID (you might want to implement AJAX to get the actual ID)
        var bc_id = val.toLowerCase().replace(/\s+/g, '_');
        document.getElementById("BookCategoryID").value = bc_id;
    }
    </script>
</body>
</html>