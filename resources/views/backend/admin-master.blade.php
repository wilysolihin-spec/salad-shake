<!DOCTYPE html>
<html lang="en">
	<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Admin Dashboard - Powerful & Modern Interface">
	<meta name="author" content="Admin Team">
	<meta name="keywords" content="admin, dashboard, management, panel">

	<!-- Favicon dan Icon Links - Complete Set -->
	<link rel="icon" href="{{ asset('backend/images/favicon.ico') }}">
	<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('backend/images/apple-touch-icon.png') }}">
	<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('backend/images/favicon-32x32.png') }}">
	<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('backend/images/favicon-16x16.png') }}">
	<link rel="manifest" href="{{ asset('backend/images/site.webmanifest') }}">
	<link rel="mask-icon" href="{{ asset('backend/images/safari-pinned-tab.svg') }}" color="#5bbad5">
	<meta name="msapplication-TileColor" content="#2d89ef">
	<meta name="msapplication-config" content="{{ asset('backend/images/browserconfig.xml') }}">
	<meta name="theme-color" content="#ffffff">

	<title>Admin - Dashboard | Management Panel</title>

	<!-- Preload Critical Resources -->
	<link rel="preload" href="{{ asset('backend/css/vendors_css.css') }}" as="style">
	<link rel="preload" href="{{ asset('backend/css/style.css') }}" as="style">
	<link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" as="script">

	<!-- Vendors Style-->
	<link rel="stylesheet" href="{{ asset('backend/css/vendors_css.css') }}">

	<!-- Style-->
	<link rel="stylesheet" href="{{ asset('backend/css/style.css') }}">
	<link rel="stylesheet" href="{{ asset('backend/css/skin_color.css') }}">

	<!-- Premium Icon Libraries -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous">

	<!-- Bootstrap Icons -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.2/font/bootstrap-icons.min.css" integrity="sha512-D1liES3uvDpPrgk7vXR/hR/sukGn7EtDWCBhXnHcc0zUz/mCAqPCRy7R1rUUGktGxODLUV5ca3dL4KU6cPPdQ==" crossorigin="anonymous">

	<!-- Feather Icons (Clean & Modern) -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.29.1/feather.min.css" integrity="sha512-Jdf0aLYr9kxBgYWU2lEWGrOWkQdrTAKgwZCDGBcIuMsUGgNWmrTcHDhyUKDhIoMjFEIpbVRjRkEwpzWfGQpA==" crossorigin="anonymous">

	<!-- Tabler Icons (Premium Quality) -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/2.44.0/tabler-icons.min.css" integrity="sha512-GKGCEPHNvw0w7nHXpMWyD7E2G7ZUmM6M1bYLp3GiCxnqjbDGTHzrVyGFYTvyQeGdC9q0FvJ8WPDwXCWaHy9Jg==" crossorigin="anonymous">

	<!-- Lucide Icons (Modern & Consistent) -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.294.0/lucide.min.css" integrity="sha512-HemJz3WYAWqhsR23tqvGxNUCfvKJEVNOKBQf0qkbWLiMGVWGLgRHQZZxmWyK9XjGxJ9oHPGC1xHjZl+tMlAkQ==" crossorigin="anonymous">

	<!-- Material Design Icons -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/MaterialDesign-Webfont/7.3.67/css/materialdesignicons.min.css" integrity="sha512-nRzny9w0V2Y1/APW+YjCRMEkDJUGAFGZMJuR3VdD8nKgY4+0UwXoNLPczLyRhojEDbK0YdNTAOLfTWdOTtK8g==" crossorigin="anonymous">

	<!-- Line Awesome (Alternative to Font Awesome) -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/line-awesome/1.3.0/line-awesome/css/line-awesome.min.css" integrity="sha512-vebUliqxrVkBy3gucMhClmyQP9On/HAWQdKDXRaAlb/FKuTbxkjPKUyqVOxAcGwFDka79eTF+YXwfke1h3/wfg==" crossorigin="anonymous">

	<!-- Google Fonts untuk Typography yang Lebih Baik -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

	{{-- Ajax jQuery (Latest Version) --}}
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous"></script>

	{{-- Toastr (Enhanced Version) --}}
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css" integrity="sha512-6S2HWzVFxruDlZxI3sXOZZ4/eJ8AcxkQH1+JjSe/ONCEqR9L4Ysq5JdT5ipqtzU7WHalNwzwBv+iE51gNHJNqQ==" crossorigin="anonymous">

	{{-- SweetAlert2 --}}
	<link rel="stylesheet" href="{{ asset('../assets/vendor_components/sweetalert2/sweetalert2.css') }}">

	<!-- Animate.css untuk Animasi -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" integrity="sha512-c42qTSw/wPZ3/5LBzD+Bw5f7bSF2oxou6wEb+I/lqeaKV5FDIfMvvRp772y4jcJLKuGUOpbJMdg/BTl50fJYAw==" crossorigin="anonymous">

	<!-- Custom CSS Variables untuk Konsistensi -->
	<style>
		:root {
			--primary-color: #667eea;
			--secondary-color: #764ba2;
			--success-color: #28a745;
			--warning-color: #ffc107;
			--danger-color: #dc3545;
			--info-color: #17a2b8;
			--light-color: #f8f9fa;
			--dark-color: #343a40;
			--font-family-primary: 'Inter', sans-serif;
			--font-family-secondary: 'Poppins', sans-serif;
			--border-radius: 8px;
			--box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
			--transition: all 0.3s ease;
		}

		body {
			font-family: var(--font-family-primary);
		}

		.icon-hover {
			transition: var(--transition);
		}

		.icon-hover:hover {
			transform: translateY(-2px);
			color: var(--primary-color);
		}
	</style>
</head>


	<body class="hold-transition dark-skin sidebar-mini theme-primary fixed">

		<div class="wrapper">
			{{-- header --}}
			@include('backend.includes.header')
			{{-- end header --}}

			{{-- sidebar --}}
			@include('backend.includes.sidebar')
			{{-- end sidebar --}}

			<!-- Content Wrapper. Contains page content -->
			<div class="content-wrapper">
				@yield('content')
			</div>

			{{-- sidebar --}}
			@include('backend.includes.footer')
			{{-- end sidebar --}}

			<div class="control-sidebar-bg"></div>
		</div>
		<!-- ./wrapper -->


		<!-- Vendor JS -->
		<script src="{{ asset('backend/js/vendors.min.js') }}"></script>
		<script src="{{ asset('../assets/icons/feather-icons/feather.min.js') }}"></script>
		<script src="{{ asset('../assets/vendor_components/easypiechart/dist/jquery.easypiechart.js') }}"></script>
		<script src="{{ asset('../assets/vendor_components/apexcharts-bundle/irregular-data-series.js') }}"></script>
		<script src="{{ asset('../assets/vendor_components/apexcharts-bundle/dist/apexcharts.js') }}"></script>

		<!-- Sunny Admin App -->
		<script src="{{ asset('backend/js/template.js') }}"></script>
		<script src="{{ asset('backend/js/pages/dashboard.js') }}"></script>

		<script src="{{ asset('../assets/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ asset('backend/js/pages/data-table.js') }}"></script>

		{{-- tags input --}}
		<script src="{{ asset('../assets/vendor_components/bootstrap-tagsinput/dist/bootstrap-tagsinput.js') }}"></script>


		{{-- cek editor --}}
		<script src="{{ asset('../assets/vendor_components/ckeditor/ckeditor.js') }}"></script>
		<script src=" {{ asset('../assets/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ asset('backend/js/pages/editor.js') }}"></script>

		{{-- toastr --}}
		<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

		<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

		<script>
			@if(Session::has('message'))
			var type = "{{ Session::get('alert-type', 'info') }}"
			switch(type) {
				case 'info' :
					toastr.info("{{ Session::get('message') }}");
					break;

					case 'success' :
					toastr.info("{{ Session::get('message') }}");
					break;

					case 'warning' :
					toastr.info("{{ Session::get('message') }}");
					break;

					case 'error' :
					toastr.info("{{ Session::get('message') }}");
					break;
			}
			@endif
		</script>

		{{-- pemberuithguan hapus --}}
		<script src="{{ asset('../assets/vendor_components/sweetalert2/sweetalert2.all.min.js') }}"></script>
		<script>
			$(function() {
				$(document).on('click', '#delete', function(e){
					e.preventDefault();
					var link = $(this).attr("href");

					Swal.fire({
						title: 'Apakah Anda Yakin ?',
						text: "Data Yang Di Hapus Tidak Bisa Kembali",
						icon: 'warning',
						showCancelButton: true,
						confirmButtomColor: '#3085d6',
						cancelButtomColor: '#d33',
						confirmButtomText: 'Ya, Hapus Saja',
						cancelButtomText: 'Batal',
					}).then((result) => {
						if (result.isConfirmed){
							window.location.href = link
							Swal.fire(
								'Deleted!',
								'Data Berhasil Dihapus.',
								'success'
							)
						}
					});
				});
			});
		</script>
	</body>
</html>
