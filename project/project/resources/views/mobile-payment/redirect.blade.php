<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ session('rtl', app()->getLocale() === 'ar') ? 'rtl' : 'ltr' }}" class="{{ session('rtl', app()->getLocale() === 'ar') ? 'rtl' : '' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ basicControl()->site_title }}</title>
    @include('layouts.locale-styles')
</head>

<body>
<form action="{{$data->url}}" method="{{$data->method}}" id="auto_submit">
    @foreach($data->val as $k=> $v)
        <input type="hidden" name="{{$k}}" value="{{$v}}"/>
    @endforeach
</form>
<script>
    document.getElementById("auto_submit").submit();
</script>
</body>

</html>

