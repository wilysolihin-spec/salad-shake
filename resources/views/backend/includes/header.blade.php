<style>
    .main-header {
        background: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,.1);
        border-bottom: 1px solid #e3e3e3;
    }

    .navbar {
        padding: 0;
        min-height: 50px;
    }

    .nav-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        transition: all 0.3s ease;
        color: #333;
        text-decoration: none;
    }

    .nav-link:hover {
        background: #f4f4f4;
        color: #3c8dbc;
    }

    .nav-link-icon {
        font-size: 18px;
    }

    .dropdown-toggle {
        border: none;
        background: none;
        padding: 0;
    }

    .dropdown-toggle img {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        border: 2px solid #ddd;
        transition: all 0.3s ease;
    }

    .dropdown-toggle:hover img {
        border-color: #3c8dbc;
    }

    .dropdown-menu {
        border: none;
        box-shadow: 0 4px 12px rgba(0,0,0,.15);
        border-radius: 8px;
        min-width: 200px;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        padding: 10px 20px;
        color: #333;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .dropdown-item:hover {
        background: #f8f9fa;
        color: #3c8dbc;
    }

    .dropdown-item i {
        margin-right: 10px;
        width: 16px;
        text-align: center;
    }

    .dropdown-divider {
        margin: 5px 0;
        border-top: 1px solid #e9ecef;
    }

    .user-body {
        padding: 0;
    }

    .navbar-custom-menu {
        display: flex;
        align-items: center;
    }

    .navbar-nav {
        display: flex;
        align-items: center;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .nav-item {
        margin-right: 10px;
    }

    .logout-button {
        background: #dc3545;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 14px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: flex;
        align-items: center;
        margin-left: 10px;
    }

    .logout-button:hover {
        background: #c82333;
        color: white;
        text-decoration: none;
    }

    .logout-button i {
        margin-right: 5px;
    }
</style>

<header class="main-header">
    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top pl-30">
        <!-- Sidebar toggle button-->
        <div>
            <ul class="nav">
                <li class="btn-group nav-item">
                    <a href="#" class="waves-effect waves-light nav-link rounded svg-bt-icon" data-toggle="push-menu" role="button" title="Toggle Menu">
                        <i class="nav-link-icon fas fa-bars"></i>
                    </a>
                </li>
                <li class="btn-group nav-item">
                    <a href="#" data-provide="fullscreen" class="waves-effect waves-light nav-link rounded svg-bt-icon" title="Full Screen">
                        <i class="nav-link-icon fas fa-expand"></i>
                    </a>
                </li>
            </ul>
        </div>

        @php
        $id = Auth::user()->id;
        $adminData = DB::table('admins')->find($id);
        @endphp

        <div class="navbar-custom-menu r-side">
            <ul class="nav navbar-nav">
                <!-- User Account-->
                <li class="dropdown user user-menu">
                    <a href="#" class="waves-effect waves-light rounded dropdown-toggle p-0" data-toggle="dropdown" title="User Account">
                        <img src="{{ (!empty($adminData->profile_photo_path)) ? url('upload/admin-images/'.
                        $adminData->profile_photo_path) : url('upload/no-image.jpg') }}" alt="User Avatar">
                    </a>
                    <ul class="dropdown-menu animated flipInX">
                        <li class="user-body">
                            <a class="dropdown-item" href="{{ route('admin.profile') }}">
                                <i class="fas fa-user text-muted"></i>Profile
                            </a>
                            <a class="dropdown-item" href="{{ route('admin.change.password') }}">
                                <i class="fas fa-key text-muted"></i>Ubah Password
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="post" style="margin: 0;">
                                @csrf
                                <a class="dropdown-item" href="{{ route('admin.logout') }}" onclick="event.preventDefault();
									this.closest('form').submit();">
                                    <i class="fas fa-sign-out-alt text-danger"></i>Keluar
                                </a>
                            </form>
                        </li>
                    </ul>
                </li>

                <!-- Quick Logout Button -->
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="post" style="margin: 0;">
                        @csrf
                        <a class="logout-button" href="{{ route('admin.logout') }}" onclick="event.preventDefault();
						this.closest('form').submit();" title="Logout">
                            <i class="fas fa-power-off"></i>Keluar
                        </a>
                    </form>
                </li>
            </ul>
        </div>
    </nav>
</header>

<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
    // Toggle fullscreen functionality
    document.addEventListener('DOMContentLoaded', function() {
        const fullscreenBtn = document.querySelector('[data-provide="fullscreen"]');

        if (fullscreenBtn) {
            fullscreenBtn.addEventListener('click', function(e) {
                e.preventDefault();

                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen().then(() => {
                        this.querySelector('i').classList.remove('fa-expand');
                        this.querySelector('i').classList.add('fa-compress');
                        this.setAttribute('title', 'Exit Full Screen');
                    });
                } else {
                    document.exitFullscreen().then(() => {
                        this.querySelector('i').classList.remove('fa-compress');
                        this.querySelector('i').classList.add('fa-expand');
                        this.setAttribute('title', 'Full Screen');
                    });
                }
            });
        }
    });
</script>
