<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Formulir Pendaftaran Umrah - {{ $member->name }}</title>
    <style>
        @page {
            size: 210mm 330mm;
            margin: 0;
        }
        html, body {
            margin: 0;
            padding: 0;
            width: 210mm;
            height: 330mm;
            font-family: "DejaVu Sans", sans-serif;
            color: #111111;
        }
        .form-page {
            position: relative;
            width: 210mm;
            height: 330mm;
            overflow: hidden;
        }
        .bg {
            position: absolute;
            left: 0;
            top: 0;
            width: 210mm;
            height: 330mm;
        }
        .cell {
            position: absolute;
            text-align: center;
            overflow: hidden;
            color: #111111;
            font-weight: normal;
        }
        .txt {
            position: absolute;
            overflow: hidden;
            white-space: nowrap;
        }
    </style>
</head>
<body>
@php
    $sx = 210 / 1191;
    $sy = 330 / 1871;
    $cellPitch = 24.38;
    $cellHeight = 22.0;
@endphp
<div class="form-page">
    <img class="bg" src="{{ $backgroundSrc }}" alt="Formulir Pendaftaran Umrah">

    @foreach($elements as $el)
        @if($el['type'] === 'cells')
            @php
                $chars = array_slice(mb_str_split((string) $el['value']), 0, (int) $el['count']);
            @endphp
            @foreach($chars as $i => $char)
                @continue($char === ' ')
                @php
                    $left = ($el['x'] + ($i * $cellPitch)) * $sx;
                    $top = $el['y'] * $sy;
                    $width = $cellPitch * $sx;
                    $height = $cellHeight * $sy;
                @endphp
                <div class="cell" style="left:{{ number_format($left, 3, '.', '') }}mm; top:{{ number_format($top, 3, '.', '') }}mm; width:{{ number_format($width, 3, '.', '') }}mm; height:{{ number_format($height, 3, '.', '') }}mm; line-height:{{ number_format($height * 0.92, 3, '.', '') }}mm; font-size:{{ $el['font_size'] ?? 7.6 }}pt;">{{ $char }}</div>
            @endforeach
        @elseif($el['type'] === 'check')
            @php
                $size = 3.05;
                $left = ($el['box_x'] + ($el['box_w'] / 2)) * $sx - ($size / 2);
                $top = ($el['box_y'] + ($el['box_h'] / 2)) * $sy - ($size / 2);
            @endphp
            <img src="{{ $checkSrc }}" style="position:absolute; left:{{ number_format($left, 3, '.', '') }}mm; top:{{ number_format($top, 3, '.', '') }}mm; width:{{ $size }}mm; height:{{ $size }}mm;" alt="✓">
        @elseif($el['type'] === 'text')
            @php
                $left = $el['x'] * $sx;
                $top = $el['y'] * $sy;
                $width = $el['w'] * $sx;
                $height = $el['h'] * $sy;
            @endphp
            <div class="txt" style="left:{{ number_format($left, 3, '.', '') }}mm; top:{{ number_format($top, 3, '.', '') }}mm; width:{{ number_format($width, 3, '.', '') }}mm; height:{{ number_format($height, 3, '.', '') }}mm; line-height:{{ number_format($height * 0.88, 3, '.', '') }}mm; font-size:{{ $el['font_size'] ?? 9 }}pt; text-align:{{ $el['align'] ?? 'left' }}; font-weight:{{ !empty($el['bold']) ? 'bold' : 'normal' }}; color:{{ $el['color'] ?? '#111111' }}; @if(!empty($el['bg'])) background-color:#ffffff; @endif">{{ $el['value'] }}</div>
        @endif
    @endforeach
</div>
</body>
</html>
