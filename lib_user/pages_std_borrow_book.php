<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include(__DIR__ . '/assets/config/config.php');
include(__DIR__ . '/assets/config/checklogin.php');
check_login();

// Generate library operation number
$length = 6;    
$Number = substr(str_shuffle('0123456789'), 0, $length);
$checksum = substr(str_shuffle('qwertyuioplkjhgfdsazxcvbnm'), 0, 20);

// Handle book borrowing
if(isset($_POST['borrow_book'])) {
    // Validate book ID
    $b_id = filter_input(INPUT_GET, 'b_id', FILTER_VALIDATE_INT);
    if (!$b_id) {
        die("Invalid book ID");
    }

    // Get all required parameters
    $b_title = $_GET['b_title'] ?? '';
    $b_isbn_no = $_GET['b_isbn_no'] ?? '';
    $bc_id = $_GET['bc_id'] ?? '';
    $bc_name = $_GET['bc_name'] ?? '';
    $lo_type = $_GET['lo_type'] ?? 'Borrow'; // Default to 'Borrow'
    $lo_number = $Number;
    $id = $_SESSION['s_id'] ?? '';
    $s_name = $_POST['s_name'] ?? '';
    $s_number = $_POST['s_number'] ?? '';
    $lo_checksum = sha1($checksum);
    $b_copies = intval($_POST['b_copies'] ?? 0) - 1; // Decrement count
    $content = $b_title . ", ISBN NO: " . $b_isbn_no . " has been borrowed";

    // Begin transaction
    $mysqli->begin_transaction();

    try {
        // Solution 1: If l_id is auto-increment in database (recommended)
        $query = "INSERT INTO iL_LibraryOperations (
            b_title, b_isbn_no, bc_id, bc_name, lo_type, b_id, 
            lo_number, s_id, s_name, s_number, lo_checksum, lo_return_date
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $mysqli->prepare($query);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $mysqli->error);
        }

        // Calculate return date (2 weeks from now)
        $return_date = date('Y-m-d', strtotime('+14 days'));
        
        $rc = $stmt->bind_param(
            'ssssssssssss', 
            $b_title, $b_isbn_no, $bc_id, $bc_name, $lo_type, 
            $b_id, $lo_number, $id, $s_name, $s_number, $lo_checksum, $return_date
        );
        
        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }

        // Update book copies
        $book_borrow = "UPDATE iL_Books SET b_copies = ? WHERE b_id = ?";
        $stmt1 = $mysqli->prepare($book_borrow);
        if (!$stmt1) {
            throw new Exception("Prepare failed: " . $mysqli->error);
        }

        $rc = $stmt1->bind_param('ii', $b_copies, $b_id);
        if (!$stmt1->execute()) {
            throw new Exception("Execute failed: " . $stmt1->error);
        }

        // Insert notification
        $notif = "INSERT INTO iL_notifications (content, user_id) VALUES (?, ?)";
        $stmt2 = $mysqli->prepare($notif);
        if (!$stmt2) {
            throw new Exception("Prepare failed: " . $mysqli->error);
        }

        $rc = $stmt2->bind_param('si', $content, $id);
        if (!$stmt2->execute()) {
            throw new Exception("Execute failed: " . $stmt2->error);
        }

        // Commit transaction
        $mysqli->commit();

        $_SESSION['success'] = "Book borrowed successfully! Please collect it from the library.";
        header("Location: pages_std_new_library_book_borrow_operation.php");
        exit();
        
    } catch (Exception $e) {
        $mysqli->rollback();
        $_SESSION['error'] = "Error: " . $e->getMessage();
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit();
    }
}
?>

<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrow Book</title>
    <?php include("assets/inc/head.php"); ?>
</head>
<body class="disable_transitions sidebar_main_open sidebar_main_swipe">
    <!-- main header -->
    <?php include("assets/inc/nav.php"); ?>
    <!-- main sidebar -->
    <?php include("assets/inc/sidebar.php"); ?>

    <div id="page_content">
        <div id="top_bar">
            <ul id="breadcrumbs">
                <li><a href="pages_std_dashboard.php">Dashboard</a></li>
                <li><a href="pages_std_new_library_book_borrow_operation.php">Library</a></li>
                <li><span>Borrow Book</span></li>
            </ul>
        </div>

        <div id="page_content_inner">
            <?php if(isset($_SESSION['error'])): ?>
                <div class="uk-alert uk-alert-danger" data-uk-alert>
                    <a href="#" class="uk-alert-close uk-close"></a>
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <?php if(isset($_SESSION['success'])): ?>
                <div class="uk-alert uk-alert-success" data-uk-alert>
                    <a href="#" class="uk-alert-close uk-close"></a>
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <div class="md-card">
                <div class="md-card-content">
                    <h3 class="heading_a">Borrow Book</h3>
                    <hr>
                    <?php
                    $b_id = filter_input(INPUT_GET, 'b_id', FILTER_VALIDATE_INT);
                    if (!$b_id) {
                        die("Invalid book ID");
                    }

                    $ret = "SELECT * FROM iL_Books WHERE b_id = ?"; 
                    $stmt = $mysqli->prepare($ret);
                    $stmt->bind_param('i', $b_id);
                    $stmt->execute();
                    $res = $stmt->get_result();
                    
                    if($row = $res->fetch_object()) {
                        $initialBookCount = $row->b_copies;
                        $newBookCount = $initialBookCount - 1;
                    ?>
                    <form method="post">
                        <div class="uk-grid" data-uk-grid-margin>
                            <div class="uk-width-medium-1-2">
                                <div class="uk-form-row">
                                    <label>Book Title</label>
                                    <input type="text" class="md-input" value="<?php echo htmlspecialchars($row->b_title); ?>" readonly>
                                    <input type="hidden" name="b_title" value="<?php echo htmlspecialchars($row->b_title); ?>">
                                </div>
                                
                                <div class="uk-form-row">
                                    <label>ISBN Number</label>
                                    <input type="text" class="md-input" value="<?php echo htmlspecialchars($row->b_isbn_no); ?>" readonly>
                                    <input type="hidden" name="b_isbn_no" value="<?php echo htmlspecialchars($row->b_isbn_no); ?>">
                                </div>
                                
                                <div class="uk-form-row">
                                    <label>Category</label>
                                    <input type="text" class="md-input" value="<?php echo htmlspecialchars($row->bc_name); ?>" readonly>
                                    <input type="hidden" name="bc_name" value="<?php echo htmlspecialchars($row->bc_name); ?>">
                                    <input type="hidden" name="bc_id" value="<?php echo htmlspecialchars($row->bc_id); ?>">
                                </div>
                                
                                <div class="uk-form-row" style="display:none">
                                    <input type="hidden" name="content" value="<?php echo htmlspecialchars($row->b_title); ?> (ISBN: <?php echo htmlspecialchars($row->b_isbn_no); ?>) borrowed">
                                </div>
                            </div>

                            <div class="uk-width-medium-1-2">
                                <div class="uk-form-row">
                                    <label>Operation Number</label>
                                    <input type="text" class="md-input" value="<?php echo $Number; ?>" readonly name="lo_number">
                                </div>
                                
                                <div class="uk-form-row" style="display:none">
                                    <input type="hidden" name="lo_checksum" value="<?php echo $checksum; ?>">
                                    <input type="hidden" name="b_copies" value="<?php echo $newBookCount; ?>">
                                    <input type="hidden" name="lo_type" value="Borrow">
                                    <input type="hidden" name="b_id" value="<?php echo $b_id; ?>">
                                </div>
                                
                                <div class="uk-form-row">
                                    <label>Return Date</label>
                                    <input type="date" class="md-input" name="lo_return_date" required 
                                           min="<?php echo date('Y-m-d'); ?>" 
                                           max="<?php echo date('Y-m-d', strtotime('+14 days')); ?>">
                                </div>
                                
                                <?php
                                $student_query = "SELECT * FROM iL_Students WHERE s_id = ?";
                                $stmt = $mysqli->prepare($student_query);
                                $stmt->bind_param('i', $_SESSION['s_id']);
                                $stmt->execute();
                                $student = $stmt->get_result()->fetch_object();
                                ?>
                                
                                <div class="uk-form-row">
                                    <label>Student Name</label>
                                    <input type="text" class="md-input" value="<?php echo htmlspecialchars($student->s_name); ?>" readonly>
                                    <input type="hidden" name="s_name" value="<?php echo htmlspecialchars($student->s_name); ?>">
                                </div>
                                
                                <div class="uk-form-row">
                                    <label>Student Number</label>
                                    <input type="text" class="md-input" value="<?php echo htmlspecialchars($student->s_number); ?>" readonly>
                                    <input type="hidden" name="s_number" value="<?php echo htmlspecialchars($student->s_number); ?>">
                                </div>
                            </div>
                            
                            <div class="uk-width-1-1 uk-margin-top">
                                <button type="submit" name="borrow_book" class="md-btn md-btn-primary md-btn-wave">
                                    <i class="material-icons">book</i> Borrow Book
                                </button>
                                <a href="pages_std_new_library_book_borrow_operation.php" class="md-btn md-btn-danger md-btn-wave">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </form>
                    <?php } else { ?>
                        <div class="uk-alert uk-alert-warning">
                            Book not found!
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <?php include("assets/inc/footer.php"); ?>
    
    <!-- JavaScript -->
    <script src="assets/js/common.min.js"></script>
    <script src="assets/js/uikit_custom.min.js"></script>
    <script src="assets/js/altair_admin_common.min.js"></script>
    
    <script>
        // Set default return date to 2 weeks from now
        document.addEventListener("DOMContentLoaded", function() {
            var returnDate = new Date();
            returnDate.setDate(returnDate.getDate() + 14);
            var formattedDate = returnDate.toISOString().substr(0, 10);
            document.querySelector("input[name='lo_return_date']").value = formattedDate;
        });
    </script>
</body>
</html>