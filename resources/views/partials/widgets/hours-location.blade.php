@php
    $daysOfWeek = [
        'hours_monday'    => 'Monday',
        'hours_tuesday'   => 'Tuesday',
        'hours_wednesday' => 'Wednesday',
        'hours_thursday'  => 'Thursday',
        'hours_friday'    => 'Friday',
        'hours_saturday'  => 'Saturday',
        'hours_sunday'    => 'Sunday',
    ];

    $todayIso = now()->format('Y-m-d');
    $rawHolidays = $data['holiday_exceptions'] ?? '[]';
    $holidayExceptions = is_array($rawHolidays) ? $rawHolidays : (json_decode((string) $rawHolidays, true) ?? []);

    $activeOrUpcomingHolidays = collect($holidayExceptions)->filter(function ($ex) use ($todayIso) {
        $start = $ex['start_date'] ?? null;
        $end   = $ex['end_date'] ?? $start;
        return $start && $end && $end >= $todayIso;
    })->sortBy('start_date')->values();
@endphp
<div class="bg-stone-100 w-full" id="contact-hours">
    <section class="py-24 max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div>
                <span class="text-amber-600 font-semibold uppercase tracking-widest text-xs block mb-2">{!! htmlspecialchars_decode($data['hours_location_badge'] ?? 'Visit Us') !!}</span>
                <h3 class="text-3xl sm:text-4xl font-serif text-stone-900 font-normal mb-8">{!! htmlspecialchars_decode($data['hours_location_heading'] ?? 'Hours & Location') !!}</h3>

                @if($activeOrUpcomingHolidays->isNotEmpty())
                    <div class="mb-4 space-y-2 text-xs bg-amber-50 p-5 rounded-2xl border border-amber-200 shadow-sm">
                        <span class="text-amber-700 font-bold uppercase tracking-wider text-[11px] block">Holiday &amp; Special Hours Notice</span>
                        @foreach($activeOrUpcomingHolidays as $holiday)
                            @php
                                $startFormatted = \Carbon\Carbon::parse($holiday['start_date'])->format('M j, Y');
                                $endFormatted   = \Carbon\Carbon::parse($holiday['end_date'] ?? $holiday['start_date'])->format('M j, Y');
                                $dateRangeLabel = ($startFormatted === $endFormatted)
                                    ? $startFormatted
                                    : ($startFormatted . ' – ' . $endFormatted);
                                $isHolidayClosed = ($holiday['status'] ?? 'closed') === 'closed';
                                $holidayHoursText = $isHolidayClosed
                                    ? 'Closed'
                                    : (!empty($holiday['custom_hours']) ? $holiday['custom_hours'] : 'Closed');
                            @endphp
                            <div class="flex justify-between items-center border-b border-amber-200/60 pb-2 last:border-0 last:pb-0 gap-4">
                                <span class="font-semibold text-stone-900">
                                    {{ $holiday['title'] ?? 'Holiday' }} <span class="text-stone-500 font-normal">({{ $dateRangeLabel }})</span>
                                </span>
                                <span class="{{ $isHolidayClosed ? 'text-rose-600 font-semibold uppercase tracking-wider' : 'text-amber-700 font-semibold' }} shrink-0">
                                    {!! htmlspecialchars_decode($holidayHoursText) !!}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
                
                <div class="space-y-3 text-xs text-stone-600 bg-white p-8 rounded-2xl border border-stone-200 shadow-sm">
                    @foreach($daysOfWeek as $key => $dayLabel)
                        @php
                            $enabledKey = $key . '_enabled';
                            $rawVal = $data[$key] ?? null;
                            
                            if (!is_null($rawVal) && trim((string)$rawVal) !== '') {
                                $dayValue = trim((string)$rawVal);
                            } else {
                                if (in_array($key, ['hours_monday', 'hours_tuesday', 'hours_wednesday', 'hours_thursday'])) {
                                    $dayValue = $data['hours_weekday'] ?? 'Closed';
                                } elseif (in_array($key, ['hours_friday', 'hours_saturday'])) {
                                    $dayValue = $data['hours_weekend'] ?? 'Closed';
                                } else {
                                    $dayValue = 'Closed';
                                }
                            }

                            $isDayEnabled = array_key_exists($enabledKey, $data)
                                ? filter_var($data[$enabledKey], FILTER_VALIDATE_BOOLEAN)
                                : (strtolower($dayValue) !== 'closed');

                            if (!$isDayEnabled) {
                                $dayValue = 'Closed';
                            }

                            $isClosed = strtolower($dayValue) === 'closed';
                        @endphp

                        <div class="flex justify-between border-b border-stone-100 pb-2.5 last:border-0 last:pb-0">
                            <span class="font-semibold text-stone-900">{{ $dayLabel }}:</span>
                            <span class="{{ $isClosed ? 'text-rose-600 font-semibold uppercase tracking-wider' : 'text-stone-700' }}">
                                {!! htmlspecialchars_decode($dayValue) !!}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 text-xs bg-stone-900 text-white p-8 rounded-2xl border border-stone-800">
                    <p class="font-serif text-base text-stone-100 mb-1">{!! htmlspecialchars_decode($data['site_name'] ?? 'Our Restaurant') !!}</p>
                    <p class="text-stone-300 leading-relaxed font-light">{!! htmlspecialchars_decode($data['address_line_1'] ?? '123 Culinary Avenue') !!}</p>
                    <p class="text-stone-300 leading-relaxed font-light">{!! htmlspecialchars_decode($data['address_line_2'] ?? 'Downtown District') !!}</p>
                </div>
            </div>

            <div class="bg-stone-200 rounded-2xl h-96 overflow-hidden border border-stone-300 relative shadow-sm">
                <iframe class="w-full h-full border-0 grayscale hover:grayscale-0 transition duration-500" 
                        src="{{ $data['maps_embed_url'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.835434509374!2d144.9537353153169!3d-37.81732337975171!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642af0f11fd81%3A0xf577d6f0273a2153!2sVictoria%20St%2C%20West%20Melbourne%20VIC%203003%2C%20Australia!5e0!3m2!1sen!2sus!4v1625000000000!5m2!1sen!2sus' }}" 
                        loading="lazy">
                </iframe>
            </div>
        </div>
    </section>
</div>