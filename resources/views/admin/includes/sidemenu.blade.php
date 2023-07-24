<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title" key="t-menu">Menu</li>

                <li>
                    <a href="{{ route('admin.dashboard') }}" class="waves-effect">
                        <i class="bx bx-home-circle"></i>
                        <span key="t-chat">Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.listings') }}" class="waves-effect">
                        <i class="bx bx-receipt"></i>
                        <span key="t-chat">Listings</span>
                    </a>
                </li>

                <li>
                    <a href="javascript: void(0)" class="has-arrow waves-effect">
                        <i class="bx bxs-user-detail"></i>
                        <span key="t-dashboards">Requests</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="javascript:void(0)" key="t-default">Approve Listing</a></li>
                        <li><a href="javascript:void(0)" key="t-saas">Edit Listing</a></li>
                        <li><a href="javascript:void(0)" key="t-saas">Delete Listing</a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript:void(0)" class="waves-effect">
                        <i class="bx bx-edit"></i>
                        <span key="t-chat">Blogs</span>
                    </a>
                </li>

            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>