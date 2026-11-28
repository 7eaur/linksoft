@extends('admin.layouts.app')
@section('page_title', __('Translate API Configuration'))
@section('content')
    <div class="content container-fluid">
        <h1 class="page-header-title mb-4">{{ __('Translate API Configuration') }}</h1>
        <div class="row gy-4">
            <div class="col-lg-3">
                @include('admin.control_panel.components.sidebar', ['settings' => config('generalsettings.settings'), 'suffix' => 'Settings'])
            </div>
            <div class="col-lg-9">
                <div class="card card-body">
                    <h2 class="h4">Azure Translator</h2>
                    <p>{{ $configured ? __('Configured in this environment') : __('Translation provider is not configured') }}</p>
                    <p>{{ __('Translation settings are managed by hosting environment variables.') }}</p>
                    <ul dir="ltr">
                        <li><code>TRANSLATE_METHOD=azure</code></li>
                        <li><code>END_POINT_URL</code></li>
                        <li><code>SUBSCRIPTION_KEY</code></li>
                        <li><code>SUBSCRIPTION_REGION</code></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
