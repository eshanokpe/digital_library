<?php
require_once('sudo/assets/config/config.php');

// Start session to check if user is logged in
session_start();

// Function to check if user is logged in
function isUserLoggedIn() {
    return isset($_SESSION['user_id']) || isset($_SESSION['staff_id']) || isset($_SESSION['sudo_id']);
}

// Function to get user subscription level (simplified for this example)
function getUserSubscriptionLevel() {
    // In a real application, you would check the user's actual subscription from database
    if (isset($_SESSION['sudo_id'])) return 'premium'; // Admin has premium access
    if (isset($_SESSION['staff_id'])) return 'basic';   // Staff has basic access
    if (isset($_SESSION['user_id'])) return 'free';     // Regular users have free access
    return 'none'; // Not logged in
}

// Function to check if user can access premium content
function canAccessPremium($bookSubscription) {
    if ($bookSubscription !== 'premium') return true; // All users can access free and basic books
    
    $userSubscription = getUserSubscriptionLevel();
    
    // Define access rules
    $accessRules = [
        'none' => ['free'],
        'free' => ['free'],
        'basic' => ['free', 'basic'],
        'premium' => ['free', 'basic', 'premium']
    ];
    
    return in_array($bookSubscription, $accessRules[$userSubscription]);
}
?>
<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Books - Digital Library - Automated and digital ways of mantaining libraries</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Place favicon.ico in the root directory -->
    <link rel="apple-touch-icon" href="images/apple-touch-icon.png">
    <link rel="shortcut icon" type="image/ico" href="images/favicon.png" />
 
    <!-- Plugin-CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/icofont.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/cardslider.css">
    <link rel="stylesheet" href="css/responsiveslides.css">

    <!-- Main-Stylesheets -->
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="css/overright.css">
    <link rel="stylesheet" href="css/theme.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <script src="js/vendor/modernizr-2.8.3.min.js"></script>
    
    <style>
        .subscription-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
            margin-left: 8px;
            text-transform: uppercase;
        }
        .subscription-free {
            background-color: #28a745;
            color: white;
        }
        .subscription-basic {
            background-color: #17a2b8;
            color: white;
        }
        .subscription-premium {
            background-color: #ffc107;
            color: #212529;
        }
        .book-card {
            position: relative;
            transition: all 0.3s ease;
        }
        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .subscription-indicator {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 10;
        }
        .premium-lock {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 24px;
            color: #ffc107;
            z-index: 5;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .book-card.premium-restricted:hover .premium-lock {
            opacity: 1;
        }
        .book-card.premium-restricted {
            opacity: 0.8;
            position: relative;
        }
        .book-card.premium-restricted::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.3);
            z-index: 2;
            border-radius: 4px;
        }
        .login-required {
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
        }
    </style>
</head>

<body data-spy="scroll" data-target="#mainmenu" data-offset="50">
   
    <header class="relative" id="sc1">
        <!-- Header-background-markup -->
        <div class="overlay-bg relative">
            <img src="images/slide/slide1.jpg" alt="">
        </div>
        <!-- Mainmenu-markup-start -->
        <div class="mainmenu-area navbar-fixed-top" data-spy="affix" data-offset-top="10">
            <nav class="navbar">
                <div class="container">
                    <div class="navbar-header">
                        <div class="space-10"></div>
                        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#mainmenu">
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <!--Logo-->
                        <a href="#sc1" class="navbar-left show"><img width="70" src="images/logo.png" alt="library"></a>
                        <div class="space-10"></div>
                    </div>
                    <!--Toggle-button-->

                    <!--Mainmenu list-->
                    <div class="navbar-right in fade" id="mainmenu">
                        <ul class="nav navbar-nav nav-white text-uppercase">
                            <li>
                                <a href="index.php">Home</a>
                            </li>
                            <li>
                                <a href="books.php">Books</a>
                            </li>
                            <?php if (isUserLoggedIn()): ?>
                                <li>
                                    <a href="<?php 
                                        if (isset($_SESSION['sudo_id'])) echo 'sudo/pages_sudo_dashboard.php';
                                        elseif (isset($_SESSION['staff_id'])) echo 'staff/pages_staff_dashboard.php';
                                        else echo 'lib_user/pages_std_dashboard.php';
                                    ?>">My Dashboard</a>
                                </li>
                                <li>
                                    <a href="logout.php">Logout</a>
                                </li>
                            <?php else: ?>
                                <li>
                                    <a href="lib_user/pages_std_index.php">Library User Login</a>
                                </li>
                                <li>
                                    <a href="staff/pages_staff_index.php">Staff Login</a>
                                </li>
                                <li>
                                    <a href="sudo/pages_sudo_index.php">Admin Login</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
        <div class="space-100"></div>
        <!-- Mainmenu-markup-end -->
        <!-- Header-jumbotron -->
        <div class="space-100"></div>
        <div class="header-text">
            <div class="container">
                <div class="row wow fadeInUp">
                    <div class="col-xs-12 col-sm-10 col-sm-offset-1 text-center">
                        <div class="jumbotron">
                            <h1 class="text-white">Choose Your Book and Proceed To Borrowing It</h1>
                            <p class="text-white">Books are categorized by subscription plans: 
                                <span class="subscription-badge subscription-free">Free</span>, 
                                <span class="subscription-badge subscription-basic">Basic</span>, 
                                <span class="subscription-badge subscription-premium">Premium</span>
                            </p>
                            <?php if (!isUserLoggedIn()): ?>
                                <p class="text-warning"><i class="icofont icofont-warning"></i> Premium books require login and appropriate subscription level</p>
                            <?php endif; ?>
                        </div>
                        <div class="title-bar white">
                            <ul class="list-inline list-unstyled">
                                <li><i class="icofont icofont-square"></i></li>
                                <li><i class="icofont icofont-square"></i></li>
                            </ul>
                        </div>
                        <div class="space-40"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="space-100"></div>
        <!-- Header-jumbotron-end -->
    </header>
    <section>
        <div class="space-80"></div>
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-md-10 pull-right">
                    <h4>Search Box</h4>
                    <div class="space-5"></div>
                    <form action="books.php" method="GET">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search" placeholder="Enter book name, author, or category" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                            <div class="input-group-btn">
                                <button type="submit" class="btn btn-primary"><i class="icofont icofont-search-alt-2"></i></button>
                            </div>
                        </div>
                    </form>
                    
                    <!-- Subscription Plan Filter -->
                    <div class="space-20"></div>
                    <div class="row">
                        <div class="col-md-12">
                            <h5>Filter by Subscription Plan:</h5>
                            <div class="btn-group" role="group">
                                <a href="books.php<?php echo isset($_GET['search']) ? '?search=' . urlencode($_GET['search']) : ''; ?>" class="btn btn-<?php echo !isset($_GET['plan']) ? 'primary' : 'default'; ?>">All Plans</a>
                                <a href="books.php?plan=free<?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>" class="btn btn-<?php echo (isset($_GET['plan']) && $_GET['plan'] == 'free') ? 'success' : 'default'; ?>">Free</a>
                                <a href="books.php?plan=basic<?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>" class="btn btn-<?php echo (isset($_GET['plan']) && $_GET['plan'] == 'basic') ? 'info' : 'default'; ?>">Basic</a>
                                <a href="books.php?plan=premium<?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>" class="btn btn-<?php echo (isset($_GET['plan']) && $_GET['plan'] == 'premium') ? 'warning' : 'default'; ?>">Premium</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-30"></div>
                    <div class="row">
                        <div class="pull-right col-xs-12 col-sm-7 col-md-6">
                            <form class="form-horizontal">
                                <div class="form-group">
                                    <label class="control-label col-xs-4" for="sort">Sort By : </label>
                                    <div class="col-xs-8">
                                        <div class="form-group">
                                            <select name="sort" id="sort" class="form-control" onchange="this.form.submit()">
                                                <option value="title" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'title') ? 'selected' : ''; ?>>Title A-Z</option>
                                                <option value="title_desc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'title_desc') ? 'selected' : ''; ?>>Title Z-A</option>
                                                <option value="latest" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'latest') ? 'selected' : ''; ?>>Latest Added</option>
                                                <option value="popular" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'popular') ? 'selected' : ''; ?>>Most Popular</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <hr>
                    <div class="space-20"></div>
                    <div class="row">
                        <!--Books-->
                        <?php
                            // Build query with filters
                            $query = "SELECT * FROM iL_Books WHERE 1=1";
                            $params = array();
                            $types = "";
                            
                            // Search filter
                            if(isset($_GET['search']) && !empty($_GET['search'])) {
                                $search = "%" . $_GET['search'] . "%";
                                $query .= " AND (b_title LIKE ? OR b_author LIKE ? OR bc_name LIKE ?)";
                                array_push($params, $search, $search, $search);
                                $types .= "sss";
                            }
                            
                            // Subscription plan filter
                            if(isset($_GET['plan']) && !empty($_GET['plan'])) {
                                $query .= " AND subscription_plan = ?";
                                array_push($params, $_GET['plan']);
                                $types .= "s";
                            }
                            
                            // Sort order
                            $sort = isset($_GET['sort']) ? $_GET['sort'] : 'title';
                            switch($sort) {
                                case 'title_desc':
                                    $query .= " ORDER BY b_title DESC";
                                    break;
                                case 'latest':
                                    $query .= " ORDER BY b_id DESC";
                                    break;
                                case 'popular':
                                    $query .= " ORDER BY b_copies DESC";
                                    break;
                                default:
                                    $query .= " ORDER BY b_title ASC";
                            }
                            
                            $stmt = $mysqli->prepare($query);
                            
                            if(!empty($params)) {
                                $stmt->bind_param($types, ...$params);
                            }
                            
                            $stmt->execute();
                            $res = $stmt->get_result();
                            
                            if($res->num_rows > 0) {
                                while($row = $res->fetch_object()) {
                                    // Determine subscription badge class
                                    $subscription_class = '';
                                    switch($row->subscription_plan) {
                                        case 'free':
                                            $subscription_class = 'subscription-free';
                                            break;
                                        case 'basic':
                                            $subscription_class = 'subscription-basic';
                                            break;
                                        case 'premium':
                                            $subscription_class = 'subscription-premium';
                                            break;
                                        default:
                                            $subscription_class = 'subscription-free';
                                    }
                                    
                                    // Check if user can access this book
                                    $canAccess = canAccessPremium($row->subscription_plan);
                                    $isPremiumRestricted = ($row->subscription_plan == 'premium' && !$canAccess);
                        ?>
                            <div class="col-xs-12 col-md-6">
                                <div class="category-item well yellow book-card <?php echo $isPremiumRestricted ? 'premium-restricted' : ''; ?>">
                                    <div class="subscription-indicator">
                                        <span class="subscription-badge <?php echo $subscription_class; ?>">
                                            <?php echo ucfirst($row->subscription_plan); ?>
                                        </span>
                                    </div>
                                    
                                    <?php if ($isPremiumRestricted): ?>
                                        <div class="premium-lock">
                                            <i class="icofont icofont-lock"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="media">
                                        <div class="media-left">
                                            <!-- Book cover image would go here -->
                                        </div>
                                        <div class="media-body">
                                            <h5><?php echo $row->b_title; ?></h5>
                                            <h6>By <?php echo $row->b_author; ?></h6>
                                            <h6>Category: <?php echo $row->bc_name; ?></h6>
                                            <h6>Available Copies: <?php echo $row->b_copies; ?></h6>
                                            <div class="space-10"></div>
                                            <ul class="list-inline list-unstyled rating-star">
                                                <li class="active"><i class="icofont icofont-star"></i></li>
                                                <li class="active"><i class="icofont icofont-star"></i></li>
                                                <li class="active"><i class="icofont icofont-star"></i></li>
                                                <li class="active"><i class="icofont icofont-star"></i></li>
                                                <li><i class="icofont icofont-star"></i></li>
                                            </ul>
                                            <div class="space-10"></div>
                                            
                                            <?php if ($canAccess): ?>
                                                <a href="book.php?book_id=<?php echo $row->b_id; ?>" class="btn btn-primary btn-sm">View Book</a>
                                            <?php else: ?>
                                                <button class="btn btn-default btn-sm" disabled>View Book</button>
                                                <div class="login-required">
                                                    <i class="icofont icofont-warning"></i> 
                                                    <?php if (!isUserLoggedIn()): ?>
                                                        <a href="lib_user/pages_std_index.php">Login required</a> for premium books
                                                    <?php else: ?>
                                                        Upgrade your subscription to access premium books
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php 
                                }
                            } else {
                                echo '<div class="col-md-12"><div class="alert alert-info">No books found matching your criteria.</div></div>';
                            }
                        ?>
                        <!--Book-->
                    </div>
                    <div class="space-60"></div>
                </div>
                <!-- Sidebar-Start -->
                <div class="col-xs-12 col-md-2">
                    <aside>
                        <h3><i class="icofont icofont-filter"></i> Filter By</h3>
                        <div class="space-30"></div>
                        <div class="sigle-sidebar">
                            <h4>Book Category</h4>
                            <hr>
                            <ul class="list-unstyled menu-tip">
                            <?php
                                //Fetch all book categories
                                $ret = "SELECT * FROM iL_BookCategories"; 
                                $stmt = $mysqli->prepare($ret);
                                $stmt->execute();
                                $res = $stmt->get_result();
                                while($row = $res->fetch_object()) {
                            ?>
                                <li><a href="books.php?search=<?php echo urlencode($row->bc_name); echo isset($_GET['plan']) ? '&plan=' . $_GET['plan'] : ''; ?>"><?php echo $row->bc_name; ?></a></li>
                            <?php }?>
                            </ul>
                            <a href="books.php<?php echo isset($_GET['plan']) ? '?plan=' . $_GET['plan'] : ''; ?>" class="btn btn-primary btn-xs">See All</a>
                        </div>
                        
                        <div class="space-20"></div>
                        <div class="sigle-sidebar">
                            <h4>Subscription Plans</h4>
                            <hr>
                            <ul class="list-unstyled menu-tip">
                                <li><a href="books.php?plan=free<?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>"><span class="subscription-badge subscription-free">Free</span> Books</a></li>
                                <li><a href="books.php?plan=basic<?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>"><span class="subscription-badge subscription-basic">Basic</span> Books</a></li>
                                <li><a href="books.php?plan=premium<?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>"><span class="subscription-badge subscription-premium">Premium</span> Books</a></li>
                            </ul>
                        </div>
                        
                        <div class="space-20"></div>
                        <div class="sigle-sidebar">
                            <h4>Your Access Level</h4>
                            <hr>
                            <div class="well well-sm">
                                <?php if (isUserLoggedIn()): ?>
                                    <p>Logged in as: 
                                        <?php 
                                            if (isset($_SESSION['sudo_id'])) echo 'Administrator';
                                            elseif (isset($_SESSION['staff_id'])) echo 'Staff Member';
                                            else echo 'Library User';
                                        ?>
                                    </p>
                                    <p>Access level: 
                                        <span class="subscription-badge subscription-<?php echo getUserSubscriptionLevel(); ?>">
                                            <?php echo ucfirst(getUserSubscriptionLevel()); ?>
                                        </span>
                                    </p>
                                <?php else: ?>
                                    <p>Not logged in</p>
                                    <p>Access level: 
                                        <span class="subscription-badge subscription-free">Free</span>
                                    </p>
                                    <a href="lib_user/pages_std_index.php" class="btn btn-primary btn-xs btn-block">Login Now</a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="space-20"></div>
                    </aside>
                </div>
                <!-- Sidebar-End -->
            </div>
        </div>
        <div class="space-80"></div>
    </section>

    <!--Footer-->
    <?php require_once('partials/footer.php');?>
    <!-- Footer-Area-End -->

    <!-- Vandor-JS -->
    <script src="js/vendor/jquery-1.12.4.min.js"></script>
    <script src="js/vendor/bootstrap.min.js"></script>
    <!-- Plugin-JS -->
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/responsiveslides.min.js"></script>
    <script src="js/jquery.cardslider.min.js"></script>
    <script src="js/pagination.js"></script>
    <script src="js/scrollUp.min.js"></script>
    <script src="js/wow.min.js"></script>
    <script src="js/plugins.js"></script>
    <!-- Active-JS -->
    <script src="js/main.js"></script>
    
    <script>
        // Set the selected sort option
        document.addEventListener('DOMContentLoaded', function() {
            var sortSelect = document.getElementById('sort');
            var urlParams = new URLSearchParams(window.location.search);
            var sortValue = urlParams.get('sort');
            
            if (sortValue) {
                sortSelect.value = sortValue;
            }
            
            // Add click event for premium restricted books
            document.querySelectorAll('.premium-restricted').forEach(function(card) {
                card.addEventListener('click', function(e) {
                    if (!e.target.closest('a') && !e.target.closest('button')) {
                        alert('Premium books require login and appropriate subscription level. Please login or upgrade your subscription.');
                    }
                });
            });
        });
    </script>

</body>
</html>