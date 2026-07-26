<!DOCTYPE html>

<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="../assets/"
  data-template="vertical-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
  <meta name="description" content="" />
  <title>@yield('title') - Admin Dapur Rasa</title>
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/css/boxicons.min.css" />

  <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}"
    class="template-customizer-theme-css" />

  <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />

  <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
  <script src="{{ asset('assets/js/config.js') }}"></script>
</head>

<body>

  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
      @include('admin.layouts.components.sidebar')

      <div class="layout-page">

        @include('admin.layouts.components.header')

        <div class="content-wrapper">

          @yield('content')

          @include('admin.layouts.components.footer')

          <div class="content-backdrop fade"></div>
        </div>

      </div>

    </div>
    <div class="layout-overlay layout-menu-toggle"></div>
  </div>

  @stack('scripts')
  <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
  <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
  <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
  <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}"></script>
  <script src="{{ asset('assets/js/dashboards-analytics.js') }}"></script>
  <script src="{{ asset('assets/js/ui-popover.js') }}"></script>
  <script src="{{ asset('assets/js/extended-ui-perfect-scrollbar.js') }}"></script>

  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>


  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var judulInput = document.getElementById('judul-berita');
      var slugInput = document.getElementById('slug-berita');

      if (judulInput && slugInput) {
        function generateSlug(text) {
          return text
            .toString()
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-+|-+$/g, '');
        }

        judulInput.addEventListener('input', function () {
          slugInput.value = generateSlug(judulInput.value);
        });
      }
    });

    document.addEventListener('DOMContentLoaded', function () {
      var notyf = new Notyf({
        duration: 4000,
        position: { x: 'right', y: 'bottom' },
        ripple: true,
        dismissible: true,
        types: [
          { type: 'success', background: '#71dd37', icon: { className: 'bx bx-check', tagName: 'i', color: '#fff' } },
          { type: 'error', background: '#ff3e1d', icon: { className: 'bx bx-error-circle', tagName: 'i', color: '#fff' } }
        ]
      });

      @if (session('success'))
        notyf.success(@json(session('success')));
      @endif

      @if (session('error'))
        notyf.error(@json(session('error')));
      @endif

      @if ($errors->any())
        @foreach ($errors->all() as $error)
          notyf.error(@json($error));
        @endforeach
      @endif
});
  </script>
  <script>
    ClassicEditor
      .create(document.querySelector('#basic-default-message'), {
        toolbar: [
          'heading',
          '|',
          'bold',
          'italic',
          'link',
          '|',
          'bulletedList',
          'numberedList',
          'blockQuote',
          '|',
          'undo',
          'redo'
        ]
      })
      .catch(error => {
        console.error(error);
      });
  </script>
</body>

</html>