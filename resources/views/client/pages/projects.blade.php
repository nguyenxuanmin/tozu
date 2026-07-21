@extends('client.layouts.master-page')

@section('title', 'Dự án')

@section('content')
    @include('client.partials.page-hero', [
        'title' => 'Dự án',
    ])

    <section class="section-space">
        <div class="wrap-content article-grid">
            @foreach ($projects as $project)
                @include('client.partials.project-card', ['project' => $project])
            @endforeach
        </div>
        @if ($projects->hasPages())
            <div class="catalog-pagination">
                {{ $projects->links('client.layouts.pagination') }}
            </div>
        @endif
    </section>
@endsection
