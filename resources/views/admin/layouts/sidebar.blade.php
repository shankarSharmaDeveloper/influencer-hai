@php
require_once app_path('Helpers/HasPermission.php');
@endphp
<style>
/* Submenu initial state */
.settings-submenu {
    list-style: none;
    margin: 0;
    padding-left: 15px;
    max-height: 0;
    opacity: 0;
    overflow: hidden;
    transform: translateY(-6px) scale(0.98);
    transition:
        max-height 0.35s ease,
        opacity 0.25s ease,
        transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
}

/* On hover: smooth slide + fade + slight zoom */
.settings-item:hover .settings-submenu {
    max-height: 120px;
    opacity: 1;
    transform: translateY(0) scale(1);
}

/* Arrow animation */
.dropdown-icon {
    font-size: 0.8rem;
    transition: transform 0.35s ease;
}

/* Rotate arrow on hover */
.settings-item:hover .dropdown-icon {
    transform: rotate(180deg);
}

/* Sub-link micro-interaction */
.settings-submenu a {
    transition:
        transform 0.2s ease,
        opacity 0.2s ease;
}

/* Subtle lift on hover */
.settings-submenu a:hover {
     opacity: 0.9;
}
.nav-link:hover{
    opacity: 0.9;
}
.nav-item{
    padding: 10px;
    width:100%;
}
.nav-item:hover{
    border-radius: 0.5em;
    background-color: rgb(55, 54, 54);
    padding: 10px;
}
.mail-submenu {
    display: none;
    list-style: none;
    padding-left: 25px;
}

.mail-item.active .mail-submenu {
    display: block;
}

.mail-toggle {
    background: transparent;
    border: none;
    width: 100%;
    text-align: left;
}
</style>
<div class="d-flex flex-column flex-shrink-0 p-3 bg-dark text-white"
    style="width: 250px; height: 100vh; position: fixed;    overflow-y: scroll;overflow-x: hidden;">
    <a href="/" class="d-flex align-items-center mb-3 mb-md-0 text-white text-decoration-none">
        <span class="fs-5">{{ config('app.name') }}</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item d-flex align-items-center">
            <i class="bi bi-house"></i>
            <a href="{{ route('admin.dashboard.index') }}" class="nav-link text-white">Dashboard</a>
        </li>
        @if(hasModulePermission([21,22,23,24]))
        <li class="nav-item d-flex align-items-center">
            <i class="bi bi-person-fill"></i>
            <a href="{{ route('admin.influencers.index') }}" class="nav-link text-white">Influencers</a>
        </li>
        @endif
        @if(hasModulePermission([31,32,33,34]))
        <li class="nav-item d-flex align-items-center">
            <i class="bi bi-people-fill"></i>
            <a href="{{ route('influencer-entry.influencers.index') }}" class="nav-link text-white">Influencer Entry</a>
        </li>
        @endif

        @if(hasModulePermission([0]))
        <hr>
        <li class="nav-item d-flex align-items-center">
            <i class="bi bi-person-badge"></i>
                <a class="nav-link text-white" href="{{ route('subadmin.influencers.subadmin-list') }}">
                    Sub Admin
                </a>
            </li>
        @endif
        @if(hasModulePermission([0]))
                <li class="nav-item d-flex align-items-center">
                    <i class="bi bi-person-badge"></i>
                        <a class="nav-link text-white" href="{{ route('guests.index') }}">
                            Guest
                        </a>
                    </li>
        @endif
        <hr>
                {{-- @if(hasModulePermission([1])) --}}
                {{-- <li class="nav-item d-flex align-items-center">
                    <i class="bi bi-card-list"></i>
                        <a class="nav-link text-white" href="{{ route('category.categories.index') }}">
                            Category
                        </a>
                    </li>
        @endif --}}
        @if(hasModulePermission([1,2,3]))
            <li class="nav-item d-flex align-items-center">
            <i class="bi bi-card-list"></i>
                <a class="nav-link text-white" href="{{ route('categorynew.index') }}">
                    Category</a>
            </li>
        @endif
        {{--  --}}
        @if(hasModulePermission([44,41,42,45,46,47,48,49,50,53,54,55,56,57,58,59]))
        <li class="nav-item d-flex align-items-center">
            <i class="bi bi-kanban-fill"></i>
                <a class="nav-link text-white" href="{{ route('campaign.campaigns.index') }}">
                    Campaign
                </a>
        </li>
        @elseif(auth()->user()?->role == 'guest')
        <li class="nav-item d-flex align-items-center">
            <i class="bi bi-kanban-fill"></i>
                <a class="nav-link text-white" href="{{ route('guests.campaignIndex') }}">
                    Campaign
                </a>
        </li>
        @endif
        {{-- @if(hasModulePermission([0]))
        <li class="nav-item d-flex align-items-center">
            <i class="bi bi-envelope-fill me-2"></i>
            <a class="nav-link text-white" href="{{ route('send.mail.index') }}">
                Send Mail
            </a>
        @endif --}}
        @if(auth()->user()?->role == 'admin')
        <li class="nav-item mail-item">
            <div class="d-flex align-items-center">
                <i class="bi bi-envelope-fill"></i>

                <button type="button" class="nav-link text-white d-flex align-items-center mail-toggle">
                    Temporary Mail
                    <span class="ms-2 dropdown-icon">▾</span>
                </button>
            </div>

            <ul class="mail-submenu">
                <li class="d-flex align-items-center">
                    <i class="bi bi-file-earmark-post"></i>
                    <a class="nav-link fs-12 text-white"
                    href="{{ route('temporary-mail-send.index') }}">
                        Mail Template
                    </a>
                </li>

                <li class="d-flex align-items-center">
                    <i class="bi bi-upload"></i>
                    <a class="nav-link fs-12 text-white"
                    href="{{ route('temporary-mail-send.temporaryMailImportIndex') }}">
                        Temp Mail Imports
                    </a>
                </li>
            </ul>
        </li>
        @endif
        @if(hasModulePermission([81, 82, 83, 84]))
        <li class="nav-item d-flex align-items-center">
            <i class="bi bi-person-lines-fill"></i>
                <a class="nav-link text-white" href="{{ route('contact-us.index') }}">
                    Contact List
                </a>
            </li>
        @endif
        @if(hasModulePermission([0]))
            <li class="nav-item d-flex align-items-center">
                <i class="bi bi-activity"></i>
                <a class="nav-link text-white" href="{{ route('admin.influencers.activitylog.index') }}">
                    Activity Log
                </a>
            </li>
        @endif

        {{-- @if(hasModulePermission([1])) --}}
        {{-- <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('admin.influencers.create-subadmin') }}">
                    Add Sub Admin
                </a>
            </li>
        @endif --}}

        @if(hasModulePermission([0]))
            <li class="nav-item settings-item ">
                <div class="d-flex align-items-center">
                    <i class="bi bi-gear-fill"></i>
                    <button class="nav-link text-white d-flex align-items-center">
                        Settings
                        <span class="ms-3 dropdown-icon">▾</span>
                    </button>
                </div>
                <ul class="settings-submenu">
                    <li class="d-flex align-items-center">
                        <i class="bi bi-pass-fill"></i>
                        <a class="nav-link fs-12 text-white" href="{{ route('admin.influencers.change-password') }}">
                            Change Password
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        <hr>

        <!-- Logout (Styled Like Other Nav Links) -->
        <li class="d-flex align-items-center">
            <i class="bi bi-box-arrow-left"></i>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link text-white w-100 text-start bg-transparent border-0">
                    Logout
                </button>
            </form>
        </li>
    </ul>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mailToggle = document.querySelector('.mail-toggle');
        const mailItem = document.querySelector('.mail-item');

        mailToggle.addEventListener('click', function () {
            mailItem.classList.toggle('active');
        });
    });
</script>
