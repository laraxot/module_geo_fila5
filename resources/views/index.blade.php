<?php

declare(strict_types=1);

?>
@extends('geo::layouts.master')

@section('content')
    <h1>Hello World</h1>

    {{-- La chiave `geo.name` non esisteva: nessun file definisce la radice `geo` e il modulo
         registra il proprio config sotto `geo.config.*` (module_quaeris_fila5#180). Era anche
         stampato con `{!! !!}`. Il nome del modulo e' una costante, non una configurazione. --}}
    <p>
        This view is loaded from module: Geo
    </p>
@stop
