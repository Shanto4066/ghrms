@extends('../layout/' . $layout)

@section('subhead')
    <title>Home</title>
@endsection

@section('subcontent')

@endsection

@section('script')
    <script>
        let theme_light = {
            "secondHandSrc": "{{ asset('resources/images/theme1/Seconds.png') }}",
            "minuteHandSrc": "{{ asset('resources/images/theme1/Minutes.png') }}",
            "hourHandSrc": "{{ asset('resources/images/theme1/H.png') }}",
            "backgroundSrc": "{{ asset('resources/images/theme1/BGG.png') }}",
            "handPivotHX": 0.5,
            "handPivotHY": 0.72,
            "handPivotMX": 0.5,
            "handPivotMY": 0.72,
            "handPivotSX": 0.5,
            "handPivotSY": 0.72
        };

        let theme_dark = {
            "secondHandSrc": "{{ asset('resources/images/theme1/Seconds.png') }}",
            "minuteHandSrc": "{{ asset('resources/images/theme1/Minutes.png') }}",
            "hourHandSrc": "{{ asset('resources/images/theme1/Hours.png') }}",
            "backgroundSrc": "{{ asset('resources/images/theme1/BGB.png') }}",
            "handPivotHX": 0.5,
            "handPivotHY": 0.72,
            "handPivotMX": 0.5,
            "handPivotMY": 0.72,
            "handPivotSX": 0.5,
            "handPivotSY": 0.72
        };

        const darkMode='{{$dark_mode}}'

        // if (darkMode==1) {
        //     let myClock = new MagicClock(1000, 200, 10, theme_dark);
        // } else {
        //     let myClock = new MagicClock(1000, 200, 10, theme_light);
        // }

        $("#llogo").addClass("rotateIn");
        setTimeout(function() {
            $("#llogo").removeClass("rotateIn");
        }, 3000);



    </script>




@endsection


