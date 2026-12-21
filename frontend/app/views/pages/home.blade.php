@extends('layout.containers.page')
@section('article')
    @typography([
        'element' => 'h2',
        'classList' => ['u-color__text--primary', 'u-margin__bottom--2']
    ])
        Välkommen!
    @endtypography
    @typography(['element' => 'p'])
        Kontrollkompassen håller julledigt. Åter i tjänst den 4 januari 2027.
    @endtypography

    @typography(['element' => 'p'])
        God Jul & Gott Nytt År<br>
        /Kontrollkompassen
    @endtypography
@stop
