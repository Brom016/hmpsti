@extends('layouts.frontend.master')
@section('content')

{{-- Breadcrumbs --}}
<section data-anim="fade" class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col-auto">
                <div class="breadcrumbs__content">
                    <div class="breadcrumbs__item"><a href="{{ route('home') }}">Utama</a></div>
                    <div class="breadcrumbs__item"><a href="{{ route('artikel') }}">Artikel</a></div>
                    <div class="breadcrumbs__item active">Detail</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Judul Artikel dan Penulis --}}
<section class="page-header -type-1">
    <div class="container">
        <div class="page-header__content">
            <div class="col-auto" data-anim="slide-up delay-1">
                <h1 class="page-header__title lh-14">{{ $model->nama }}</h1>
                <div class="row mt-10">
                    <div class="col-auto d-flex align-items-center">
                        <a href="{{ $model->user->username ? url($model->user->username) : route('anggota.id', $model->user->id) }}"
                           class="d-flex page-header__text align-items-center">
                            <img src="{{ $model->user->anggota->fotoUrl() }}"
                                 onerror="this.src='{{ $model->user->anggota->fotoUrlDefault() }}';"
                                 class="author me-2"
                                 style="width:30px; height:30px; object-fit:cover; border-radius:50%;"
                                 alt="{{ $model->user->name }}">
                            <span class="text-purple-1">{{ $model->user->name }}</span>
                        </a>
                    </div>
                    <div class="col-auto">
                        <p class="page-header__text">{{ $model->dateFormat() }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Isi Artikel --}}
<section class="layout-pt-md layout-pb-lg">
    <div class="container">
        <div class="blogSection">
            <div class="blogCard">
                <div class="row justify-center">
                    <div class="col-xl-8 col-lg-9 col-md-11">
                        <div class="blogCard__content">
                            {!! $model->detail !!}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Share dan Tags --}}
            <div class="row justify-center pt-30">
                <div class="col-xl-8 col-lg-9 col-md-11">
                    <div class="row y-gap-20 justify-between items-center">
                        <div class="col-auto d-flex align-items-center">
                            <div class="fw-500 text-dark-1 me-3">Share</div>
                            <div class="d-flex x-gap-15">
                                @php
                                    $shareUrl = route('artikel', $model->slug);
                                    $shareTitle = $model->nama;
                                    $shareImg = asset($model->foto);
                                    $shareSummary = $model->excerpt;
                                @endphp
                                @foreach ([
                                    ['url' => "https://www.facebook.com/sharer.php?u=$shareUrl", 'icon' => 'facebook-f', 'label' => 'Facebook'],
                                    ['url' => "https://api.whatsapp.com/send?text=$shareUrl $shareTitle", 'icon' => 'whatsapp', 'label' => 'WhatsApp'],
                                    ['url' => "https://twitter.com/share?url=$shareUrl&text=$shareTitle", 'icon' => 'twitter', 'label' => 'Twitter'],
                                    ['url' => "https://www.linkedin.com/shareArticle?mini=true&url=$shareUrl&title=$shareTitle&summary=$shareSummary", 'icon' => 'linkedin-in', 'label' => 'LinkedIn'],
                                    ['url' => "https://pinterest.com/pin/create/button/?url=$shareUrl&media=$shareImg&description=$shareTitle", 'icon' => 'pinterest', 'label' => 'Pinterest'],
                                    ['url' => "https://telegram.me/share/url?url=$shareUrl&text=$shareTitle", 'icon' => 'telegram-plane', 'label' => 'Telegram'],
                                    ['url' => "mailto:?subject=$shareTitle&body=Check out this site: $shareUrl", 'icon' => 'envelope', 'label' => 'Email'],
                                ] as $s)
                                    <a href="{{ $s['url'] }}" target="_blank" aria-label="Bagikan ke {{ $s['label'] }}" title="Share ke {{ $s['label'] }}">
                                        <i class="fab fa-{{ $s['icon'] }}"></i>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-auto">
                            <div class="row x-gap-10 y-gap-10">
                                @foreach ($model->tags as $tag)
                                    <div class="col-auto">
                                        <a href="{{ url("artikel?tag=$tag->slug") }}" class="badge -sm -light-3 text-11 text-dark-1">
                                            {{ $tag->nama }}
                                        </a>
                                    </div>
                                @endforeach
                                @foreach ($model->categories as $kategori)
                                    <div class="col-auto">
                                        <a href="{{ url("artikel?kategori=$kategori->slug") }}" class="badge -sm -light-3 text-11 text-dark-1">
                                            {{ $kategori->nama }}
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Komentar --}}
            <div class="row justify-center pt-30">
                <div class="col-xl-8 col-lg-9 col-md-11 border-top-light pt-30">
                    <div id="disqus_thread"></div>
                    <script>
                        var disqus_config = function () {
                            this.page.url = '{{ Request::url() }}';
                            this.page.identifier = '{{ $model->slug }}';
                        };
                        (function () {
                            var d = document, s = d.createElement('script');
                            s.src = 'https://karmapack.disqus.com/embed.js';
                            s.setAttribute('data-timestamp', +new Date());
                            (d.head || d.body).appendChild(s);
                        })();
                    </script>
                    <noscript>Aktifkan JavaScript untuk melihat <a href="https://disqus.com/?ref_noscript">komentar dari Disqus</a>.</noscript>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Related Posts --}}
<section class="layout-pt-lg layout-pb-lg bg-light-4">
    <div class="container" data-anim-wrap>
        <div class="row justify-center text-center" data-anim-child="slide-up delay-1">
            <div class="col-auto">
                <div class="sectionTitle">
                    <h2 class="sectionTitle__title">Related Posts</h2>
                    <p class="sectionTitle__text">List more related posts</p>
                </div>
            </div>
        </div>

        <div class="row y-gap-30 pt-60">
            @foreach ($top_article as $k => $a)
                @php
                    $foto = $a->foto ? asset($a->foto) : 'https://i.ytimg.com/vi/' . check_image_youtube($a->detail) . '/sddefault.jpg';
                @endphp
                <div class="col-lg-3 col-md-6" data-anim-child="slide-up delay-{{ $k + 2 }}">
                    <div class="blogCard -type-1">
                        <div class="blogCard__image">
                            <img src="{{ $foto }}" alt="{{ $a->nama }}" style="width:100%; height:250px; object-fit:cover; border-radius:16px;">
                        </div>
                        <div class="blogCard__content mt-20">
                            <a href="{{ route('artikel', $a->slug) }}">
                                <h4 class="blogCard__title text-17 lh-15 mt-5" style="color: var(--color-purple-1);">
                                    {{ $a->nama }}
                                </h4>
                            </a>
                            <div class="blogCard__date text-14 mt-5">
                                {{ \Carbon\Carbon::parse($a->date)->translatedFormat('d F Y') }}
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection

