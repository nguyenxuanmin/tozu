@extends('client.layouts.master-page')

@section('title', 'Giới thiệu')

@section('content')
    @include('client.partials.page-hero', [
        'title' => 'Giới thiệu',
    ])

    <section class="section-space">
        <div class="wrap-content">
            <div class="rich-text">
                {!! $about->content !!}
            </div>
        </div>
    </section>
@endsection
