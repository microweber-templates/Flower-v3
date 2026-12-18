@extends('templates.base::layouts.master')

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">
        <section class="section">
            <img loading="lazy" class="img-fluid w-100" src="{{ template_asset('img/content/hero.jpg') }}" alt="">
            <div class="container py-5">
                <h1 class="mb-3">Stems cut this morning</h1>
                <p>Flower is a neighborhood shop for bunches wrapped to order, buckets of tulips, and roses that still smell like the garden path.</p>
                <p>Visit the shop</p>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">On the bench</h2>
                <div class="row gy-4">
                    <div class="col-md-4">
                        <img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/content/hero.jpg') }}" alt="">
                        <h3 class="h4">Wrapped bunches</h3>
                        <p>Pink and white blooms on the wood table, tied for the person who is already on the way.</p>
                    </div>
                    <div class="col-md-4">
                        <img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/content/second.jpg') }}" alt="">
                        <h3 class="h4">Shop buckets</h3>
                        <p>Tulips and ranunculus standing in metal pails, ready to mix by color or by stem.</p>
                    </div>
                    <div class="col-md-4">
                        <img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/content/third.jpg') }}" alt="">
                        <h3 class="h4">Garden path</h3>
                        <p>Roses and lavender along the stone walk, the same varieties we cut for the counter.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <img loading="lazy" class="img-fluid w-100 rounded" src="{{ template_asset('img/content/second.jpg') }}" alt="">
                    </div>
                    <div class="col-lg-6">
                        <h2 class="mb-3">Arranged in the shop</h2>
                        <p>We cut, condition, and wrap at the bench. Orders for a table or a doorway go out the same day when the stems are in.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">What we wrap</h2>
                <div class="row gy-4">
                    <div class="col-md-4">
                        <h3 class="h4">Hand bunch</h3>
                        <p>A mixed wrap from whatever is open on the bench.</p>
                    </div>
                    <div class="col-md-4">
                        <h3 class="h4">Shop order</h3>
                        <p>Buckets chosen by color for a room or a dinner.</p>
                    </div>
                    <div class="col-md-4">
                        <h3 class="h4">Path flowers</h3>
                        <p>Seasonal roses and herbs cut from the walk outside.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">The door is on the corner</h2>
                <p>Buckets are full by midmorning. Wrapped orders leave before dusk.</p>
            </div>
        </section>
    </div>

@endsection
