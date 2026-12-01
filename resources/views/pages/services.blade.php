@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Horizon offers Lottery Application, Charter Enrollment, Core Curriculum Track, Family Accountability Conference, After-School Club, and Summer Bridge across Phoenix, Scottsdale, Tempe, Mesa & Maricopa County.</p>
        <div class="grid-3">
            @foreach([
                ['lottery-application','Lottery Application','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['charter-enrollment','Charter Enrollment','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['core-curriculum-track','Core Curriculum Track','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['family-accountability-conference','Family Accountability Conference','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
                ['after-school-club','After-School Club','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['summer-bridge','Summer Bridge','https://images.unsplash.com/photo-1523245800774-8f2160e47475?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
