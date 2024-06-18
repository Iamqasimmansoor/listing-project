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
                    <a href="{{ route('admin.schedule.listings') }}" class="waves-effect">
                        <i class="bx bx-add-to-queue"></i>
                        <span key="t-chat">Schedule Listings</span>
                    </a>
                </li>

                <li>
                    <a href="javascript: void(0)" class="has-arrow waves-effect">
                        <i class="bx bxs-user-detail"></i>
                        <span key="t-dashboards">Requests</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('admin.approve_requests') }}" key="t-default">Approve Listing</a></li>
                        <li><a href="{{ route('admin.edit_requests') }}" key="t-saas">Edit Listing</a></li>
                        <li><a href="{{ route('admin.delete_requests') }}" key="t-saas">Delete Listing</a></li>
                    </ul>
                </li>

                <li>
                    <a href="{{ route('admin.blogs') }}" class="waves-effect">
                        <i class="bx bx-edit"></i>
                        <span key="t-chat">Blogs</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.upload_images') }}" class="waves-effect">
                        <i class="bx bx-upload"></i>
                        <span key="t-chat">Upload Images</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.messages') }}" class="waves-effect">
                        <i class="bx bx-message"></i>
                        <span key="t-chat">Messages</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.seo_fields') }}" class="waves-effect">
                        <i class="bx bx-search-alt"></i>
                        <span key="t-chat">Seo Fields</span>
                    </a>
                </li>

            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>