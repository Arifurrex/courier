<x-base-layout>
{{-- x-base-layout মানে এই পেজটা একটা layout (base-layout) এর ভেতরে রেন্ডার হবে। --}}


    {{-- Laravel এর slot মানে হলো — তুমি layout এ কোনো নির্দিষ্ট জায়গা ফাঁকা রেখেছো (placeholder)।
     যখন পেজ render হবে, তখন তুমি চাইলে সেই ফাঁকা জায়গায় নিজের content বসাতে পারবে। --}}
    <x-slot name="pageTitle">
        @lang('view.dashboard')
        {{-- @lang() মানে translation ফাইল থেকে টেক্সট আনা (মাল্টি-ল্যাঙ্গুয়েজ সাপোর্টের জন্য)। --}}
        {{-- এখানে name="pageTitle" মানে হলো layout এর ভেতরে যেখানেই {{ $pageTitle }} লেখা আছে, সেখানে Dashboard বসবে --}}
    </x-slot>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
            @if (app('hook')->get('dashboard_count'))
            {{-- এখানে app('hook')->get('dashboard_count') দিয়ে হুক সিস্টেম থেকে data নেওয়া হচ্ছে। --}}
            {{-- এখানে দেখা যাচ্ছে app('hook') থেকে dashboard_count ডেটা আনা হচ্ছে। --}}
            {{-- Laravel এর ভেতরে তুমি কোনো service container থেকে কিছু resolve করতে পারো app() ফাংশন দিয়ে।
                 app('hook') মানে হচ্ছে — service container এ একটা hook নামের class / object bind করা আছে।
                 সেটার ভেতর get('dashboard_count') বা get('dashboard_latest_list') কল করে তুমি কিছু data নিচ্ছো। --}}
                @foreach(app('hook')->get('dashboard_count') as $componentView)
                    {!! $componentView !!}
                @endforeach
            @endif
        </div>
        <!-- /.row -->
        <!-- Main row -->
        <div class="row">
            @if (app('hook')->get('dashboard_latest_list'))
                {{-- এখানে app('hook')->get('dashboard_latest_list') দিয়ে হুক সিস্টেম থেকে data নেওয়া হচ্ছে। --}}
                {{-- $dashboard_count = view('cargo::'.$adminTheme.'.components.dashboard_count'); --}}
                {{-- Modules\Cargo\Resources\views\adminLte\components\dashboard_count.blade.php ei file load hobe --}}
                @foreach(app('hook')->get('dashboard_latest_list') as $componentView)
                    {!! $componentView !!}
                @endforeach
            @endif
        </div>
        <!-- /.row (main row) -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</x-base-layout>
