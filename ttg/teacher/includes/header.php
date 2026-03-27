<div class="header-section">
    <div class="header-wrap">
        <div class="header-btn lg-screen">
            <div class="page-header-btn pull-left">
                <button class="btn btn-default btn-sidebar-toggle">
                    <i class="ti-menu"></i>
                </button>
            </div>
            <div class="page-header-btn pull-right">
                <ul class="list-inline notification-list">
                    <li class="list-inline-item dropdown">
                        <a href="#" class="btn btn-default" data-toggle="dropdown">
                            <i class="ti-user"></i>
                            <?php echo isset($_SESSION['teacher_name']) ? htmlentities($_SESSION['teacher_name']) : 'Teacher'; ?>
                            <i class="ti-angle-down"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-right">
                            <li><a href="logout.php"><i class="ti-power-off"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
