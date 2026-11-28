
@if (session()->has('success'))
    <script>
        Notiflix.Notify.success({{ Js::from(__(session('success'))) }});
    </script>
@endif

@if (session()->has('error'))
    <script>
        Notiflix.Notify.failure({{ Js::from(__(session('error'))) }});
    </script>
@endif

@if (session()->has('warning'))
    <script>
        Notiflix.Notify.warning({{ Js::from(__(session('warning'))) }});
    </script>
@endif

