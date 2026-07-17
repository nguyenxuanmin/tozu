@extends('client.layouts.master-page')

@section('title', $project['title'])

@section('content')
    @include('client.partials.page-hero', [
        'title' => $project['title'],
    ])

    <section class="section-space">
        <div class="wrap-content article-detail-layout">
            <article class="article-detail rich-text">
                <header class="article-detail__header">
                    <h2>{{ $project['title'] }}</h2>
                </header>
                {!! $project['content'] !!}
            </article>
            @if (count($relatedProjects))
                <aside class="related-news">
                    <h2>Dự án khác</h2>
                    @foreach ($relatedProjects as $relatedProject)
                        <a href="{{ route('client.project_detail', $relatedProject['slug']) }}">{{ $relatedProject['title'] }}</a>
                    @endforeach
                </aside>
            @endif
        </div>
    </section>
@endsection
