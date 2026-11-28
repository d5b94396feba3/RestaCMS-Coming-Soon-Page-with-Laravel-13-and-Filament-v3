@if(!empty($data['body']))
    @php
        $bodyContent = preg_replace_callback(
            '/<img([^>]+)src=["\']([^"\']+)["\']/i',
            function ($matches) {
                $attrs = $matches[1];
                $src = $matches[2];
                if (!Str::startsWith($src, ['http://', 'https://', 'data:', '/storage/'])) {
                    $src = asset('storage/' . ltrim($src, '/'));
                }
                if (!preg_match('/loading=["\']/i', $attrs)) {
                    $attrs .= ' loading="lazy"';
                }
                return '<img' . $attrs . ' src="' . $src . '"';
            },
            $data['body']
        );
        $bodyContent = preg_replace_callback(
            '/<(iframe|video)([^>]*)/i',
            function ($matches) {
                $tag = $matches[1];
                $attrs = $matches[2];
                if (!preg_match('/loading=["\']/i', $attrs)) {
                    $attrs .= ' loading="lazy"';
                }
                return '<' . $tag . $attrs;
            },
            $bodyContent
        );
    @endphp

    <div class="max-w-4xl mx-auto px-6 py-4">
        <div class="custom-rich-text text-slate-800 text-sm sm:text-base leading-relaxed">
            {!! $bodyContent !!}
        </div>
    </div>
@endif