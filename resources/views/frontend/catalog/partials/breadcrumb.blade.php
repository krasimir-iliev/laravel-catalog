<nav>
    <ol class="breadcrumb border bg-white shadow-sm">
        @foreach($breadcrumbs as $single)
            <li @class(['breadcrumb-item', 'pl-1' => $loop->first])>
                <a href="{{ $single['url'] }}">{{ $single['title'] }}</a>
            </li>
        @endforeach
    </ol>
</nav>
