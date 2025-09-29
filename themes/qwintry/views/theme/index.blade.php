{{--

  - তুমি একেকটা কন্টেইনার ( $homepage_containers ) ডাটাবেস থেকে আনছো।
  - প্রতিটা কন্টেইনারে আবার একাধিক সেকশন ( $container['sections'] ) আছে।
  - প্রতিটা সেকশন আবার আলাদা Blade ফাইল (@include($section_blade_path)) থেকে লোড হচ্ছে।
  - আরেকটা fallback আছে → যদি সেকশন না থাকে তাহলে widget view দেখাবে।
  - মানে এটা একধরনের Dynamic Theme Builder System, যেখানে ডাটাবেস ঠিক করে দেয় কোন container/section কোন Blade ফাইল লোড হবে।


  1.ভেঙে ভেঙে শিখো → পুরো কোড মুখস্থ না করে অংশভাগে ভাগ করো:

   প্রথমে @forelse ($homepage_containers as $container) → container লুপ

   তারপর @foreach ($container['sections'] as $section) → section লুপ

   প্রতিটা section এর জন্য @include($section_blade_path)


  2.Key Point ধরে রাখো:

   $homepage_containers = theme_setting_containers টেবিল

   $container['sections'] = custom_setting টেবিল

   view()->exists() → আগে চেক করে তারপর include

   @empty → fallback message (demo import link দেখায়)


  --}}

@extends('theme.layout.layout-theme')


@section('page-title')
    @lang('view.home')
@endsection


@section('content')

@php
    $homepage_containers = theme_setting_containers('homepage');
@endphp


<div class="bd-content-wrap">
    <div class="cfix"></div>

    <div class="bd-container entry-content-only">
        <div class="vc_row wpb_row vc_row-fluid">

            @forelse ($homepage_containers as $container)
            {{--$container holo theme_setting_containers table  --}}
                <div
                    class="{{ $container->container_width_class }} {{ array_key_exists('container_sticky', $container->data) && $container->data['container_sticky'] ? 'theia_stickys is-fixeds' : '' }}"
                    style="{{ isset($container->data['container_width']) && $container->data['container_width'] == 'full_width' ? 'clear: both;' : '' }} isset(theme_setting_container_image($container->id,'container_bg_img')) && theme_setting_container_image($container->id,'container_bg_img') != '' ?? background-image: url(theme_setting_container_image($container->id,'container_bg_img'));"
                >
                    <div class="bd-container">

                        @foreach ($container['sections'] as $section)
                        {{--$section holo custom_setting table  --}}
                            @if ($section['section'])
                                @php
                                    $section_blade_path = 'theme.components.homepage.' . $section['section'];
                                    // $section_blade_path = 'theme.components.homepage.banner';
                                @endphp
                                @if (view()->exists($section_blade_path) && array_key_exists('display', $section->data) && $section->data['display'] == true)

                                    <div class="full-width {{ $section['section'] }}">
                                        @include($section_blade_path, ['section' => $section, 'data' => $section->data])
                            {{-- @include('theme.components.homepage.banner', ['section' => $section, 'data' => $section->data]) --}}

                                    </div>
                                @endif
                            @else
                                <div class="full-width">
                                    {!! $section->widget_view !!}
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @empty

            <div class="container" style="padding-top: 150px;">
                <div class="alert alert-success" role="alert">
                    <h5>
                        @lang('theme_easyship::view.if_home_empty')
                        <a href="{{ fr_route('theme-setting.edit', ['place' => 'import_demo']) }}"
                                style="border-bottom: 1px solid;"
                                target="_blank">@lang('theme_easyship::view.here')</a>
                    </h5>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>


@endsection
