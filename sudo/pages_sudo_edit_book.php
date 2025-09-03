<?php 
    session_start();
    include('assets/config/config.php');
    include('assets/config/checklogin.php');
    check_login();

    // Handle AJAX request for category ID
    if (isset($_POST['bc_name']) && isset($_POST['ajax_request'])) {
        $bc_name = $_POST['bc_name'];
        $query = "SELECT bc_id FROM iL_BookCategories WHERE bc_name = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param('s', $bc_name);
        $stmt->execute();
        $stmt->bind_result($bc_id);
        $stmt->fetch();
        echo $bc_id;
        $stmt->close();
        exit;
    }

    // Initialize variables
    $success = $err = "";

    // Check if book_id is set in the URL
    if(!isset($_GET['book_id'])) {
        $err = "No book selected for editing.";
    } else {
        $book_id = $_GET['book_id'];
    }

    //edit book
    if(isset($_POST['update_book']))
    { 
        $book_id = $_GET['book_id'];
        $b_title  = $_POST['b_title'];
        $b_author = $_POST['b_author'];
        $b_isbn_no = $_POST['b_isbn_no'];
        $b_publisher = $_POST['b_publisher'];
        $bc_id = $_POST['bc_id'];
        $bc_name = $_POST['bc_name'];
        $b_status = $_POST['b_status'];
        $b_summary = $_POST['b_summary'];
        $b_copies = $_POST['b_copies'];
        $subscription_plan = $_POST['subscription_plan'];
        
        // Handle file upload
        if(!empty($_FILES["b_coverimage"]["name"])) {
            $b_coverimage = $_FILES["b_coverimage"]["name"];
            move_uploaded_file($_FILES["b_coverimage"]["tmp_name"],"assets/img/books/".$_FILES["b_coverimage"]["name"]); 
        } else {
            // Keep the existing image if no new image is uploaded
            $ret = "SELECT b_coverimage FROM iL_Books WHERE b_id = ?"; 
            $stmt = $mysqli->prepare($ret);
            $stmt->bind_param('i', $book_id);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_object();
            $b_coverimage = $row->b_coverimage;
        }
        
        // Update book information
        $query = "UPDATE iL_Books SET b_title=?, b_author=?, b_isbn_no=?, b_publisher=?, bc_id=?, bc_name=?, b_status=?, b_summary=?, b_copies=?, b_coverimage=?, subscription_plan=? WHERE b_id =?";
        $stmt = $mysqli->prepare($query);
        
        if($stmt) {
            // Bind parameters
            $stmt->bind_param('sssssssssssi', $b_title, $b_author, $b_isbn_no, $b_publisher, $bc_id, $bc_name, $b_status, $b_summary, $b_copies, $b_coverimage, $subscription_plan, $book_id);
            
            if($stmt->execute()) {
                $success = "Book Record Updated";
                // Redirect after successful update
                header("refresh:2;url=pages_sudo_manage_books.php");
            } else {
                $err = "Error executing query: " . $stmt->error;
            }
        } else {
            $err = "Error preparing query: " . $mysqli->error;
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
    
    <?php
    if(isset($book_id)) {
        $ret = "SELECT * FROM iL_Books WHERE b_id = ?"; 
        $stmt = $mysqli->prepare($ret);
        $stmt->bind_param('i', $book_id);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if($res->num_rows > 0) {
            $row = $res->fetch_object();
    ?>
        <div id="page_content">
            <!--Breadcrums-->
                <div id="top_bar">
                    <ul id="breadcrumbs">
                        <li><a href="pages_sudo_dashboard.php">Dashboard</a></li>
                        <li><a href="pages_sudo_manage_books.php">Book Inventory</a></li>
                        <li><span>Update Book</span></li>
                    </ul>
                </div>

            <div id="page_content_inner">
                <!-- Display success/error messages -->
                <?php if(!empty($success)): ?>
                    <div class="uk-alert uk-alert-success" data-uk-alert>
                        <a href="#" class="uk-alert-close uk-close"></a>
                        <p><?php echo $success; ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if(!empty($err)): ?>
                    <div class="uk-alert uk-alert-danger" data-uk-alert>
                        <a href="#" class="uk-alert-close uk-close"></a>
                        <p><?php echo $err; ?></p>
                    </div>
                <?php endif; ?>

                <div class="md-card">
                    <div class="md-card-content">
                        <h3 class="heading_a">Please Fill All Fields</h3>
                        <hr>
                        <form method="post" enctype="multipart/form-data" id="updateBookForm">
                            <input type="hidden" name="book_id" value="<?php echo $book_id; ?>">
                            <div class="uk-grid" data-uk-grid-margin>
                                <div class="uk-width-medium-1-2">
                                    <div class="uk-form-row">
                                        <label>Book Title</label>
                                        <input type="text" value="<?php echo $row->b_title;?>" required name="b_title" class="md-input" />
                                    </div>
                                    <div class="uk-form-row">
                                        <label>Book ISBN No</label>
                                        <input type="text" required value="<?php echo $row->b_isbn_no;?>" name="b_isbn_no" class="md-input label-fixed" />
                                    </div>
                                    <div class="uk-form-row">
                                        <label>Book Author</label>
                                        <input type="text" value="<?php echo $row->b_author;?>" required name="b_author" class="md-input"  />
                                    </div>
                                    <div class="uk-form-row" style="display:none">
                                        <label>Book Status</label>
                                        <input type="text" required name="b_status" value="Available" class="md-input"  />
                                    </div>
                                </div>

                                <div class="uk-width-medium-1-2">
                                    <div class="uk-form-row">
                                        <label>Book Publisher</label>
                                        <input type="text" value="<?php echo $row->b_publisher;?>" required class="md-input" name="b_publisher" />
                                    </div>

                                    <div class="uk-form-row">
                                        <label>Number Of Copies</label>
                                        <input type="text" value="<?php echo $row->b_copies;?>" required name="b_copies" class="md-input"  />
                                    </div>
                                    
                                    <div class="uk-form-row">
                                        <label>Book Category</label>
                                        <select required name="bc_name" class="md-input" id="bc_name">
                                            <option value="">Select Book Category</option>
                                            <?php
                                                $cat_query = "SELECT * FROM iL_BookCategories"; 
                                                $cat_stmt = $mysqli->prepare($cat_query);
                                                $cat_stmt->execute();
                                                $cat_res = $cat_stmt->get_result();
                                                while($cat_row = $cat_res->fetch_object()) {
                                            ?>
                                                <option value="<?php echo $cat_row->bc_name;?>" <?php echo $row->bc_name == $cat_row->bc_name ? 'selected' : ''; ?>>
                                                    <?php echo $cat_row->bc_name;?>
                                                </option>
                                            <?php }?>
                                        </select>
                                    </div>

                                    <div class="uk-form-row" style="display:none">
                                        <label>Book Category ID</label>
                                        <input type="text" id="BookCategoryID" required name="bc_id" class="md-input" value="<?php echo $row->bc_id; ?>" />
                                    </div>
                                    
                                    <div class="uk-form-row">
                                        <label>Subscription Plan</label>
                                        <select required name="subscription_plan" class="md-input">
                                            <option value="free" <?php echo $row->subscription_plan == 'free' ? 'selected' : ''; ?>>Free</option>
                                            <option value="basic" <?php echo $row->subscription_plan == 'basic' ? 'selected' : ''; ?>>Basic</option>
                                            <option value="premium" <?php echo $row->subscription_plan == 'premium' ? 'selected' : ''; ?>>Premium</option>
                                        </select>
                                    </div>

                                </div>

                                <div class="uk-width-medium-2-2">
                                    <div id="file_upload-drop" class="uk-file-upload">
                                        <p class="uk-text">Drop Book Cover Image</p>
                                        <p class="uk-text-muted uk-text-small uk-margin-small-bottom">or</p>
                                        <a class="uk-form-file md-btn">Choose File<input id="file_upload-select" name="b_coverimage" type="file"></a>
                                    </div>
                                    <div class="uk-margin-top">
                                        <strong>Current Image:</strong> <?php echo $row->b_coverimage; ?>
                                    </div>
                                </div>

                                <div class="uk-width-medium-2-2">
                                    <div class="uk-form-row">
                                        <label>Book Cover Page Summary</label>
                                        <textarea cols="30" rows="10" class="md-input" name="b_summary"><?php echo $row->b_summary;?></textarea>
                                    </div>
                                </div>
                                <div class="uk-width-medium-2-2">
                                    <div class="uk-form-row">
                                        <div class="uk-input-group">
                                            <input type="submit" class="md-btn md-btn-success" name="update_book" value="Update Book" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    <?php 
        } else {
            echo "<div class='uk-alert uk-alert-danger'>Book not found.</div>";
        }
    } else {
        echo "<div class='uk-alert uk-alert-danger'>No book ID specified.</div>";
    }
    ?>
    <!--Footer-->
    <?php require_once('assets/inc/footer.php');?>
    <!--Footer-->

    <!-- google web fonts -->
    <script>
        WebFontConfig = {
            google: {
                families: [
                    'Source+Code+Pro:400,700:latin',
                    'Roboto:400,300,500,700,400italic:latin'
                ]
            }
        };
        (function() {
            var wf = document.createElement('script');
            wf.src = ('https:' == document.location.protocol ? 'https' : 'http') +
            '://ajax.googleapis.com/ajax/libs/webfont/1/webfont.js';
            wf.type = 'text/javascript';
            wf.async = 'true';
            var s = document.getElementsByTagName('script')[0];
            s.parentNode.insertBefore(wf, s);
        })();
    </script>

    <!-- common functions -->
    <script src="assets/js/common.min.js"></script>
    <!-- uikit functions -->
    <script src="assets/js/uikit_custom.min.js"></script>
    <!-- altair common functions/helpers -->
    <script src="assets/js/altair_admin_common.min.js"></script>

    <script>
        // Function to get book category ID based on name
        function getBookId(val) {
            if (!val) return;
            
            $.ajax({
                type: "POST",
                url: window.location.href, // Post to the same page
                data: {
                    'bc_name': val,
                    'ajax_request': true
                },
                success: function(data){
                    if (data) {
                        $('#BookCategoryID').val(data);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching category ID:', error);
                }
            });
        }

        // Initialize category ID on page load
        $(document).ready(function() {
            var initialCategory = $('#bc_name').val();
            if (initialCategory) {
                getBookId(initialCategory);
            }
            
            // Add change event listener
            $('#bc_name').change(function() {
                getBookId($(this).val());
            });
        });

        // Form validation
        $('#updateBookForm').on('submit', function(e) {
            var valid = true;
            
            // Check required fields
            $(this).find('input[required], select[required]').each(function() {
                if(!$(this).val()) {
                    valid = false;
                    $(this).addClass('md-input-danger');
                } else {
                    $(this).removeClass('md-input-danger');
                }
            });
            
            if(!valid) {
                e.preventDefault();
                alert('Please fill all required fields.');
            }
        });

        $(function() {
            if(isHighDensity()) {
                $.getScript( "assets/js/custom/dense.min.js", function(data) {
                    // enable hires images
                    altair_helpers.retina_images();
                });
            }
            if(Modernizr.touch) {
                // fastClick (touch devices)
                FastClick.attach(document.body);
            }
        });
        $(window).load(function() {
            // ie fixes
            altair_helpers.ie_fix();
        });
    </script>
</body>
</html>