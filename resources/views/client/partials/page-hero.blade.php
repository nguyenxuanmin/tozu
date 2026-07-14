<section class="page-hero">
    <div class="wrap-content">
        <p>{{ $eyebrow ?? 'TOZU' }}</p>
        <h1>{{ $title }}</h1>
        @isset($description)
            <span>{{ $description }}</span>
        @endisset
    </div>
</section>
