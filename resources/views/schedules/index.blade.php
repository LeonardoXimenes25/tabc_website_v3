@extends('layouts.app')

@section('content')
<div class="container py-4" style="min-height: 100vh">

    @php
    $breadcrumbItems = [
        ['title' => 'Horariu', 'link' => route('schedules.index'), 'active' => true],
    ];

    // Helper untuk label & badge
    function eventBadge($typeCode) {
        switch ($typeCode) {
            case 'sunday_service':
                return ['label' => 'Ibadah Minggu', 'class' => 'badge-sunday-service'];
            case 'good_friday':
            case 'christmas':
            case 'easter':
                return ['label' => ucfirst(str_replace('_', ' ', $typeCode)), 'class' => 'badge-worship'];
            case 'prayer_fellowship':
            case 'youth_fellowship':
            case 'family_fellowship':
                return ['label' => ucfirst(str_replace('_', ' ', $typeCode)), 'class' => 'badge-fellowship'];
            default:
                return ['label' => 'Acara', 'class' => 'badge-other'];
        }
    }
    @endphp

    @include('partials.breadcrumb_search', ['breadcrumbItems' => $breadcrumbItems])

    <!-- Filter Bulan & Tahun -->
    <div class="row justify-content-center mt-5">
        <div class="col-md-8 col-lg-6">
            <form method="GET" action="{{ route('schedules.index') }}" class="row g-3 align-items-center justify-content-center">
                <div class="col-auto">
                    <select name="month" class="form-select">
                        @foreach(range(1, 12) as $month)
                            <option value="{{ $month }}" {{ $month == $currentMonth ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($month)->isoFormat('MMMM') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <select name="year" class="form-select">
                        @foreach(range(2020, 2030) as $year)
                            <option value="{{ $year }}" {{ $year == $currentYear ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary" type="submit">
                        <i data-feather="filter" class="me-2"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Desktop Calendar -->
    <div class="d-none d-md-block">
        <div class="calendar-grid">
            {{-- Header Hari --}}
            <div class="row calendar-header">
                @foreach(['Segunda', 'Tersa', 'Kuarta', 'Kinta', 'Sexta', 'Sabadu', 'Domingu'] as $day)
                    <div class="col calendar-day-header {{ $loop->last ? 'sunday-header' : '' }}">
                        <strong>{{ $day }}</strong>
                    </div>
                @endforeach
            </div>

            @php
                $firstDay = \Carbon\Carbon::create($currentYear, $currentMonth, 1);
                $startDay = $firstDay->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
                $endDay = $firstDay->copy()->endOfMonth()->endOfWeek(\Carbon\Carbon::SUNDAY);
                $eventsByDay = $events->groupBy(fn($event) => \Carbon\Carbon::parse($event->date)->day);
            @endphp

            <div class="calendar-body">
                @for($date = $startDay->copy(); $date->lte($endDay); $date->addDay())
                    @if($date->dayOfWeek == \Carbon\Carbon::MONDAY)
                        <div class="row calendar-week">
                    @endif

                    <div class="col calendar-day 
                        {{ !$date->isSameMonth($firstDay) ? 'calendar-day-outside' : '' }} 
                        {{ $date->isToday() ? 'calendar-day-today' : '' }}"
                        style="border: 1px solid #dee2e6;">
                        
                        <div class="calendar-day-number {{ $date->dayOfWeek == \Carbon\Carbon::SUNDAY ? 'sunday-text' : '' }}">
                            <strong>{{ $date->day }}</strong>
                            @if($date->isSameMonth($firstDay) && $eventsByDay->has($date->day))
                                <span class="badge bg-secondary rounded-pill event-count">
                                    {{ $eventsByDay->get($date->day)->count() }}
                                </span>
                            @endif
                        </div>

                        @if($date->isSameMonth($firstDay) && $eventsByDay->has($date->day))
                            <div class="calendar-events">
                                @foreach($eventsByDay->get($date->day)->take(3) as $event)
                                    @php
                                        $isWorship = $event instanceof \App\Models\Worship;
                                        $type = $isWorship ? 'worship' : 'fellowship';
                                        $categoryName = $event->type->name ?? '';
                                        $typeCode = $event->type->code ?? '';
                                        $badge = eventBadge($typeCode);
                                    @endphp

                                    <a href="{{ route('schedules.show', ['type' => $type, 'id' => $event->id]) }}" class="text-decoration-none">
                                        <div class="calendar-event">
                                            <span class="event-type-badge {{ $badge['class'] }}">
                                                {{ $categoryName }}
                                            </span>
                                            <div class="event-theme text-muted">{{ \Illuminate\Support\Str::limit($event->theme, 15) }}</div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    @if($date->dayOfWeek == \Carbon\Carbon::SUNDAY)
                        </div>
                    @endif
                @endfor
            </div>
        </div>
    </div>

    <!-- Mobile Calendar -->
    <div class="d-md-none mt-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">{{ $firstDay->isoFormat('MMMM YYYY') }}</h5>
            </div>
            <div class="card-body p-0">
                @if($events->count() > 0)
                    <ul class="list-group list-group-flush">
                        @foreach($events->sortBy('date') as $event)
                            @php
                                $eventDate = \Carbon\Carbon::parse($event->date);
                                $isSunday = $eventDate->dayOfWeek === \Carbon\Carbon::SUNDAY;
                                $isWorship = $event instanceof \App\Models\Worship;
                                $type = $isWorship ? 'worship' : 'fellowship';
                                $categoryName = $event->type->name ?? '';
                                $typeCode = $event->type->code ?? '';
                                $badge = eventBadge($typeCode);
                            @endphp
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong class="d-block {{ $isSunday ? 'sunday-text' : '' }}">
                                            {{ $eventDate->isoFormat('dddd, D MMMM YYYY') }}
                                        </strong>
                                        <a href="{{ route('schedules.show', ['type' => $type, 'id' => $event->id]) }}" class="text-decoration-none">
                                            <div class="d-flex flex-column">
                                                <span class="{{ $badge['class'] }} rounded-pill px-2 py-1 d-inline-block mt-1 mb-1">
                                                    {{ $categoryName }}
                                                </span>
                                                <small class="text-muted">{{ \Illuminate\Support\Str::limit($event->theme, 30) }}</small>
                                            </div>
                                        </a>
                                    </div>
                                    <i class="bi bi-calendar-event {{ $isSunday ? 'sunday-text' : 'text-muted' }}"></i>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-calendar-x fs-1"></i>
                        <p class="mt-2">Tidak ada acara di bulan ini</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .badge-sunday-service { background-color: #4e73df; color: white; }
    .badge-worship { background-color: #1cc88a; color: white; }
    .badge-fellowship { background-color: #f6c23e; color: black; }
    .badge-other { background-color: #858796; color: white; }
</style>
@endpush
