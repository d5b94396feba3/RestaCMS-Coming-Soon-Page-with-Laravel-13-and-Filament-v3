@if(!empty($data['html_code']))
    @php
        $htmlCode = preg_replace_callback(
            '/<(img|iframe|video)([^>]*)/i',
            function ($matches) {
                $tag = $matches[1];
                $attrs = $matches[2];
                if (!preg_match('/loading=["\']/i', $attrs)) {
                    $attrs .= ' loading="lazy"';
                }
                return '<' . $tag . $attrs;
            },
            $data['html_code']
        );
    @endphp
    <div class="max-w-4xl mx-auto px-6 py-4">
        <div class="w-full overflow-hidden">
            {!! $htmlCode !!}
        </div>
    </div>
@endif