@props([
    'title',
    'subtitle' => 'Admin BAPETEN.Go.Id',
    'smallClass' => null,
    'parent' => null,
    'parentRoute' => null,
    'parentParams' => [],
    'active' => null,
])

<section class="content-header">
    <h1>{{ $title }}@if ($smallClass) <small class="{{ $smallClass }}">{{ $subtitle }}</small>@else <small>{{ $subtitle }}</small>@endif</h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-dashboard"></i> Home</a></li>
        @if ($parent && $parentRoute)
            <li><a href="{{ route($parentRoute, $parentParams) }}">{{ $parent }}</a></li>
        @endif
        <li class="active">{{ $active ?? $title }}</li>
    </ol>
</section>
