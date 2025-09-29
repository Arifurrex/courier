@php

    $header_setting = theme_setting('header.header'); // custom_setting table theke data ane
    if(!$header_setting) $header_setting = array(); // যদি empty/false/null হয় → $header_setting কে খালি array বানিয়ে দিচ্ছে।

    $repoPosts = new Modules\Blog\Repositories\PostRepository(); //PostRepository instance banalo
    $new_articles_count = array_key_exists('new_articles_count', $header_setting) && $header_setting['new_articles_count'] ? intval($header_setting['new_articles_count']) : 21; // new_articles_count jodi thake and tar value thake tahole oita ke integer e convert kore nibe, na thakle 21 nibe
    $latest_posts = $repoPosts->getPosts('latest', $new_articles_count); // latest posts gulo ane

@endphp

<ul class="nav-list close-web-menu list-unstyled mb-0">
    {{-- home anbe --}}
    @if (array_key_exists('display_home_icon', $header_setting) && $header_setting['display_home_icon'])
        <li class="nav-item">
            <a class="nav-link" href="{{ fr_route('home') }}" style="{{ array_key_exists('header_text_color', $header_setting) && $header_setting['header_text_color'] ? "color: {$header_setting['header_text_color']};" :  ''  }}">@lang('theme_easyship::view.home') </a>
        </li>
    @endif

    {{-- left side er baki manu and submanu gulo anbe like tracking, shipment calculator sample page news --}}
    {!! get_menu_header() !!}
</ul>


<style type="text/css" media="all">

  @media (max-width: 1000px)
  {
    .close-web-menu{
        display: none !important;
    }
  }
</style>


