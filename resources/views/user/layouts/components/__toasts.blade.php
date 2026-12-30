{{-- Veyora Global toast (SweetAlert2) --}}
{{-- Layout e __scripts er pore include koro: @include('user.layouts.components.__toast') --}}
<script>
(function () {
    var items = [];
    @foreach (['success' => 'success', 'error' => 'error', 'warning' => 'warning', 'info' => 'info'] as $key => $icon)
        @if (session($key))
            items.push({ icon: @json($icon), title: @json(session($key)) });
        @endif
    @endforeach
    @if ($errors->any())
        items.push({ icon: 'error', title: @json(implode(' ', $errors->all())) });
    @endif

    function fire(icon, title) {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: icon || 'success',
            title: title,
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    }

    function run() {
        window.toast = function (title, icon) { fire(icon, title); };
        items.forEach(function (item, i) {
            setTimeout(function () { fire(item.icon, item.title); }, i * 400);
        });
    }

    if (window.Swal) {
        run();
    } else {
        var s = document.createElement('script');
        s.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js';
        s.onload = run;
        document.head.appendChild(s);
    }
})();
</script>
