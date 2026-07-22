<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }
        body{
            overflow-x:hidden;
            background: white;
        }
        #sidebar{
            position:fixed;
            top:0;
            left:0;
            width:250px;
            height:100vh;
            background:#212529;
            overflow-y:auto;
            transition:0.3s ease;
            z-index:1050;
        }
        #content{
            margin-left:250px;
            width:calc(100% - 250px);
            min-height:100vh;
            padding:20px;
            transition:0.3s ease;
        }
        .topbar{
            display:flex;
            align-items:center;
            gap:10px;
            margin-bottom:20px;
            background:#fff;
            padding:12px 15px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.05);
        }
        #overlay{
            position:fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background:rgba(0,0,0,0.5);
            z-index:1040;
            display:none;
        }
        #overlay.show{
            display:block;
        }
        table.dataTable {
            width: 100% !important;
        }
        .dataTables_wrapper {
            width: 100%;
            overflow-x: auto;
        }
        #content {
            overflow-x: auto;
        }
        .container,.container-lg{
            max-width: 100% !important;
        }
        .dataTables_wrapper .row {
            width: 100%;
            margin: 0;
        }
        .dataTables_filter {
            margin-bottom: 10px;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0.4em 0.8em !important;
            border: 1px solid transparent !important;
            background: transparent !important;
            color: inherit !important;
            padding: 0em !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #e9ecef !important;
            border: 1px solid #dee2e6 !important;
            color: #000 !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #0d6efd !important;
            color: #fff !important;
            border: 1px solid #0d6efd !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:focus {
            outline: none !important;
            box-shadow: none !important;
        }
        .table-responsive {
            overflow-x: auto;
        }
        .select2-container {
            width: 100% !important;
        }
        .form-select,
        .form-control {
            width: 100%;
        }
        .form-select-sm{
            width: 4rem !important;
        }
        .filter-group{
            width:100%;
        }
        .filter-toggle{
            width:100%;
            border:none;
            background:#fff;
            padding:12px;
            border-radius:10px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            border:1px solid #0d6efd;
            font-weight:600;
        }
        .collapse-content{
            background:#fff;
            padding:15px;
            border-radius:10px;
            margin-top:8px;
            box-shadow:0 2px 10px rgba(0,0,0,0.05);
        }
        .select2-container{
            width:100% !important;
        }
        .select2-selection{
            min-height:40px !important;
            border:1px solid #0d6efd !important;
        }
        .slider{
            width:100%;
        }
        .filter-actions{
            display:flex;
            gap:10px;
            align-items:center;
            height:100%;
        }
        .btn-search,
        .btn-reset{
            border:none;
            padding:10px 20px;
            border-radius:8px;
            font-weight:600;
        }
        .btn-search{
            background:#0d6efd;
            color:#fff;
        }
        .btn-reset{
            background:#dc3545;
            color:#fff;
        }
        .topbar{
            display: none;
        }
        @media(max-width:768px){
            #sidebar{
                left:-250px;
            }
            #sidebar.show{
                left:0;
            }
            #content{
                margin-left:0;
                width:100%;
                padding:15px;
            }
            .topbar{
                display: flex;
            }
            .dataTables_filter input{
                width:100% !important;
                margin-top:10px;
            }
            .dataTables_length{
                display: none;
            }
            .dataTables_info{
                display: none;
            }
            .btn.btn-primary.w-25{
                width: 100% !important;
            }
            .filter-actions{
                width:100%;
                flex-direction:column;
            }
            .btn-search,
            .btn-reset{
                width:100%;
            }
            .page-header{
                display: none;
            }
            .page-title{
                display: none;
            }
            .influencerEntryHeader{
                display: flex;
            }
            .influencerEntryHeader .btn{
                height: 3em;
                font-size: 6px;
                text-align: center;
            }
            .mediaCampaignShow{
                display: inline-grid;
                gap: 5px;
            }
            .categoryIndex{
                display: block !important;
            }
            .activityLogList{
                display: block !important;
            }
            .responsive-layout {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr);
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div id="overlay"></div>

    <div id="sidebar">
        @include('admin.layouts.sidebar')
    </div>

    <div id="content">
        <div class="topbar">
            <button class="btn btn-dark d-md-none" id="toggleSidebar">
                <i class="bi bi-list"></i>
            </button>
            <h5 class="mb-0">
                @yield('title', 'Dashboard')
            </h5>
        </div>
        @yield('content')
    </div>

    <div class="modal fade" id="globalConfirmModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Confirm action
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p id="globalConfirmMessage">
                        Are you sure?
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="button" class="btn btn-warning" id="globalConfirmYes">
                        Yes, continue
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="globalUpdateModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Update action
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p id="globalUpdateMessage">
                        Are you sure?
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="button" class="btn btn-warning" id="globalUpdateYes">
                        Yes, continue
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    {{-- <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script> --}}
    {{-- <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script> --}}


    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const toggleBtn = document.getElementById('toggleSidebar');
        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });
        overlay.addEventListener('click', function () {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    </script>
    @stack('scripts')
</body>
</html>
