@extends('layouts.app')

@section('content')
@include('partials.widgets.styles')

<div class="w-full bg-white text-slate-900">   
<div class="w-full">

@php
    $contentBlocks = [];
    $rawContent = $page->content ?? '';
    $globalSettings = $settings ?? [];

    if (is_string($rawContent)) {
        $pattern = '/\[widget\s+type=["\']([a-z0-9_]+)["\'](?:\s+data=["\'](.*?)["\']|\s+data=\'(.*?)\')?\]/is';
        preg_match_all($pattern, $rawContent, $matches, PREG_SET_ORDER);
        $splitParts = preg_split($pattern, $rawContent);
        
        foreach ($splitParts as $index => $part) {
            if (!empty(trim(strip_tags($part, '<img><iframe><video>')))) {
                $contentBlocks[] = ['type' => 'rich_text', 'data' => ['body' => $part]];
            }
            if (isset($matches[$index])) {
                $type = $matches[$index][1];
                $rawWidgetData = $matches[$index][2] !== '' ? $matches[$index][2] : ($matches[$index][3] ?? '');
                $blockData = [];
                if (!empty($rawWidgetData)) {
                    $decodedJson = json_decode($rawWidgetData, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decodedJson)) {
                        $blockData = $decodedJson;
                    } else {
                        $decodedBase64 = base64_decode($rawWidgetData, true);
                        $blockData = json_decode($decodedBase64, true) ?? [];
                    }
                }
                $contentBlocks[] = [
                    'type' => $type,
                    'data' => array_merge($globalSettings, $blockData)
                ];
            }
        }
    } elseif (is_array($rawContent)) {
        $contentBlocks = $rawContent;
    }

    $parseSidesText = function($item) {
        $sides = $item->sides ?? ($item->included_sides ?? null);
        if ($sides) {
            if (is_string($sides)) return $sides;
            if (is_array($sides)) return implode(', ', array_filter($sides));
        }
        if (!empty($item->ingredients)) {
            $ings = $item->ingredients;
            if (is_string($ings)) {
                $decoded = json_decode($ings, true);
                if (json_last_error() === JSON_ERROR_NONE) $ings = $decoded;
            }
            if (is_iterable($ings)) {
                $names = [];
                foreach ($ings as $ing) {
                    if (is_array($ing) && isset($ing['name'])) $names[] = $ing['name'];
                    elseif (is_object($ing) && isset($ing->name)) $names[] = $ing->name;
                    elseif (is_string($ing)) $names[] = $ing;
                }
                return implode(', ', array_filter($names));
            }
        }
        return null;
    };
@endphp

@if(is_array($contentBlocks) && count($contentBlocks) > 0)
    @foreach($contentBlocks as $block)
        @php 
            $type = $block['type'] ?? '';
            $data = array_merge($globalSettings, $block['data'] ?? []); 
        @endphp

        @if($type === 'rich_text')
            @include('partials.widgets.rich-text', ['data' => $data])
        @elseif($type === 'raw_html')
            @include('partials.widgets.raw-html', ['data' => $data])
        @elseif($type === 'hero_slider_widget' || $type === 'hero_specials_block')
            @include('partials.widgets.hero-slider', ['data' => $data])
        @elseif($type === 'highlights_bar_widget' || $type === 'highlights_block')
            @include('partials.widgets.highlights-bar', ['data' => $data])
        @elseif($type === 'culinary_tradition_widget')
            @include('partials.widgets.culinary-tradition', ['data' => $data])
        @elseif($type === 'about_heritage_widget' || $type === 'our_story_block')
            @include('partials.widgets.about-heritage', ['data' => $data])
        @elseif($type === 'delivery_section_widget')
            @include('partials.widgets.delivery-section', ['data' => $data])
        @elseif($type === 'testimonials_widget')
            @include('partials.widgets.testimonials', ['data' => $data])
        @elseif($type === 'hours_location_widget')
            @include('partials.widgets.hours-location', ['data' => $data])
        @elseif($type === 'featured_menu_grid_widget')
            @include('partials.widgets.featured-menu-grid', ['data' => $data, 'parseSidesText' => $parseSidesText])
        @endif
    @endforeach
@else
    <div class="max-w-4xl mx-auto px-6 py-6 pb-20">
        <div class="custom-rich-text text-slate-800 text-sm sm:text-base leading-relaxed">
            {!! is_string($page->content) ? $page->content : '' !!}
        </div>
    </div>
@endif

    </div>
</div>
@endsection